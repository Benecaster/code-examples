<?php
// Tell Video Podcast Enhanced where ffmpeg is, and read whether this server can publish audio-only episodes

// A static ffmpeg build kept outside the server's PATH.
add_filter( 'benecaster_video_podcast_enhanced_ffmpeg_path', fn( string $path ): string => '/home/example/bin/ffmpeg' );
