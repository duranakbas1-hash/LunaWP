import Hls from 'hls.js';

window.Hls = Hls;

window.dispatchEvent(new Event('lunawatch:hls-ready'));