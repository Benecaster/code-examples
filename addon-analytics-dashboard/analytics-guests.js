// Read the Analytics Dashboard figures by guest

const url = window.benecasterAnalyticsDashboard.apiUrl + 'analytics/guests?show_id=12&date_from=2026-10-01&date_to=2026-10-31';
const byGuest = await ( await fetch( url, { headers: { 'X-WP-Nonce': window.benecasterAdmin.nonce } } ) ).json();
if ( ! byGuest.available ) {
    // No episode in the dates has a guest (Guest Manager off, not installed, or no guests): draw nothing.
}
// byGuest.guests → [ { guest_id: 1, name: 'Ann', episode_ids: [ 41, 42 ], episodes: 2, downloads: 150,
//                      recipients: 12, opened: 7, clicked: 2, open_rate: 58.3, click_rate: 16.7 }, … ]  most downloads first
// byGuest.totals → the same figures with each episode counted once
// byGuest.email_available, byGuest.downloads_tracked, byGuest.tier_slug
