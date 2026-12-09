<?php

return [
    'ffmpeg_binary' => env('FFMPEG_BINARY', '/usr/bin/ffmpeg'),
    'ffprobe_binary' => env('FFPROBE_BINARY', '/usr/bin/ffprobe'),
    'timeout' => env('FFMPEG_TIMEOUT', 3600),
    'threads' => env('FFMPEG_THREADS', 2),
];
