<?php
// Change the emails a buyer gets

// Theme override: copy the add-on's template to
//   wp-content/themes/your-theme/benecaster/emails/episode-sales-access-granted.php
// It receives $product_name, $episode_titles, $feed_url and core's globals ($show_title, $account_url …).

// Or keep the template and change the subject for one show.
// Tags in the returned subject are still replaced after this filter runs.
add_filter( 'benecaster_email_subject_episode_sales_access_granted', function ( string $subject, ?int $user_id, ?int $show_id ): string {
    return 123 === $show_id ? 'Your episodes are ready: {{product_name}}' : $subject;
}, 10, 3 );
