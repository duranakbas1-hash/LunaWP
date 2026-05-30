<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\WatchRoom;
use App\Models\WatchRoomUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WatchRoomController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $this->deleteExpiredRooms();

        $data = $request->validate([
            'episode_id' => ['required', 'integer', 'exists:episodes,id'],
        ]);

        $episode = Episode::query()
            ->with('anime')
            ->findOrFail($data['episode_id']);

        WatchRoom::query()
            ->where('host_user_id', $request->user()->id)
            ->delete();

        WatchRoomUser::query()
            ->where('user_id', $request->user()->id)
            ->delete();

        $room = WatchRoom::query()->create([
            'code' => $this->generateCode(),
            'host_user_id' => $request->user()->id,
            'anime_id' => $episode->anime_id,
            'episode_id' => $episode->id,
            'max_users' => 4,
            'current_second' => 0,
            'is_playing' => false,
            'expires_at' => now()->addHours(6),
        ]);

        WatchRoomUser::query()->create([
            'watch_room_id' => $room->id,
            'user_id' => $request->user()->id,
            'session_id' => $request->session()->getId(),
            'joined_at' => now(),
            'last_seen_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Oda oluşturuldu.',
            'room' => [
                'code' => $room->code,
                'users_count' => 1,
                'max_users' => $room->max_users,
                'is_host' => true,
                'current_second' => $room->current_second,
                'is_playing' => $room->is_playing,
            ],
        ]);
    }

    public function join(Request $request): JsonResponse
    {
        $this->deleteExpiredRooms();

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'episode_id' => ['required', 'integer', 'exists:episodes,id'],
        ]);

        $code = Str::upper(trim($data['code']));

        $room = WatchRoom::query()
            ->withCount('users')
            ->where('code', $code)
            ->first();

        if (! $room) {
            return response()->json([
                'ok' => false,
                'message' => 'Bu kodla aktif oda bulunamadı.',
            ], 404);
        }

        if ($room->expires_at && $room->expires_at->isPast()) {
            $room->delete();

            return response()->json([
                'ok' => false,
                'message' => 'Bu oda süresi dolduğu için silindi.',
            ], 410);
        }

        if ((int) $room->episode_id !== (int) $data['episode_id']) {
            return response()->json([
                'ok' => false,
                'message' => 'Bu oda farklı bir bölüm için oluşturulmuş.',
            ], 422);
        }

        $alreadyJoined = WatchRoomUser::query()
            ->where('watch_room_id', $room->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if (! $alreadyJoined && $room->users_count >= $room->max_users) {
            return response()->json([
                'ok' => false,
                'message' => 'Bu oda dolu. En fazla 4 kişi katılabilir.',
            ], 422);
        }

        WatchRoomUser::query()
            ->where('user_id', $request->user()->id)
            ->where('watch_room_id', '!=', $room->id)
            ->delete();

        WatchRoomUser::query()->updateOrCreate(
            [
                'watch_room_id' => $room->id,
                'user_id' => $request->user()->id,
            ],
            [
                'session_id' => $request->session()->getId(),
                'joined_at' => now(),
                'last_seen_at' => now(),
            ]
        );

        $room->refresh();

        return response()->json([
            'ok' => true,
            'message' => 'Odaya katıldın.',
            'room' => [
                'code' => $room->code,
                'users_count' => $room->users()->count(),
                'max_users' => $room->max_users,
                'is_host' => $room->host_user_id === $request->user()->id,
                'current_second' => $room->current_second,
                'is_playing' => $room->is_playing,
            ],
        ]);
    }

    public function leave(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $code = Str::upper(trim($data['code']));

        $room = WatchRoom::query()
            ->where('code', $code)
            ->first();

        if (! $room) {
            return response()->json([
                'ok' => true,
                'message' => 'Oda zaten kapalı.',
                'room_deleted' => true,
            ]);
        }

        if ($room->host_user_id === $request->user()->id) {
            $room->delete();

            return response()->json([
                'ok' => true,
                'message' => 'Oda sahibi ayrıldığı için oda silindi.',
                'room_deleted' => true,
            ]);
        }

        WatchRoomUser::query()
            ->where('watch_room_id', $room->id)
            ->where('user_id', $request->user()->id)
            ->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Odadan ayrıldın.',
            'room_deleted' => false,
        ]);
    }

    public function sync(Request $request): JsonResponse
    {
        $this->deleteExpiredRooms();

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'current_second' => ['required', 'integer', 'min:0', 'max:86400'],
            'is_playing' => ['required', 'boolean'],
        ]);

        $code = Str::upper(trim($data['code']));

        $room = WatchRoom::query()
            ->where('code', $code)
            ->first();

        if (! $room) {
            return response()->json([
                'ok' => false,
                'message' => 'Oda kapandı.',
                'room_deleted' => true,
            ], 404);
        }

        if ($room->host_user_id !== $request->user()->id) {
            return response()->json([
                'ok' => false,
                'message' => 'Sadece oda sahibi senkronu yönetebilir.',
            ], 403);
        }

        $room->update([
            'current_second' => $data['current_second'],
            'is_playing' => $data['is_playing'],
        ]);

        WatchRoomUser::query()
            ->where('watch_room_id', $room->id)
            ->where('user_id', $request->user()->id)
            ->update([
                'last_seen_at' => now(),
            ]);

        return response()->json([
            'ok' => true,
            'room' => [
                'code' => $room->code,
                'users_count' => $room->users()->count(),
                'max_users' => $room->max_users,
                'is_host' => true,
                'current_second' => $room->current_second,
                'is_playing' => $room->is_playing,
            ],
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $this->deleteExpiredRooms();

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $code = Str::upper(trim($data['code']));

        $room = WatchRoom::query()
            ->where('code', $code)
            ->first();

        if (! $room) {
            return response()->json([
                'ok' => true,
                'room_deleted' => true,
                'message' => 'Oda kapandı.',
            ]);
        }

        $isMember = WatchRoomUser::query()
            ->where('watch_room_id', $room->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if (! $isMember) {
            return response()->json([
                'ok' => false,
                'message' => 'Bu odada değilsin.',
            ], 403);
        }

        WatchRoomUser::query()
            ->where('watch_room_id', $room->id)
            ->where('user_id', $request->user()->id)
            ->update([
                'last_seen_at' => now(),
            ]);

        return response()->json([
            'ok' => true,
            'room_deleted' => false,
            'room' => [
                'code' => $room->code,
                'users_count' => $room->users()->count(),
                'max_users' => $room->max_users,
                'is_host' => $room->host_user_id === $request->user()->id,
                'current_second' => $room->current_second,
                'is_playing' => $room->is_playing,
            ],
        ]);
    }

    private function generateCode(): string
    {
        do {
            $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            $suffix = '';

            for ($i = 0; $i < 4; $i++) {
                $suffix .= $characters[random_int(0, strlen($characters) - 1)];
            }

            $code = 'LW-' . $suffix;
        } while (WatchRoom::query()->where('code', $code)->exists());

        return $code;
    }

    private function deleteExpiredRooms(): void
    {
        WatchRoom::query()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->delete();
    }
}