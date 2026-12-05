<?php
// Read and change an episode's interview questions, and run code when they are saved

add_action( 'benecaster_podcast_workflow_after_save_interview_questions', function ( int $episode_id, array $questions, int $show_id ): void {
    // Keep a producer's prep sheet in step with the questions.
    my_plugin_write_prep_sheet( $episode_id, array_column( $questions, 'text' ) );
}, 10, 3 );
