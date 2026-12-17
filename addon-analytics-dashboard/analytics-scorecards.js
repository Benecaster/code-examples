// Read the Analytics Dashboard scorecards, Patreon and Supercast patrons beside the subscribers

const url = window.benecasterAnalyticsDashboard.apiUrl + 'analytics/scorecards?show_id=12&date_from=2026-10-01&date_to=2026-10-07';
const cards = await ( await fetch( url, { headers: { 'X-WP-Nonce': window.benecasterAdmin.nonce } } ) ).json();
// cards → { show_ids: [ 12 ], date_from: '2026-10-01', date_to: '2026-10-07', tier_slug: null, expiry_days: 90,
//   platforms: [ { show_id: 12, show_name: 'Night Shift', platform: 'patreon', status: 'active', count: 280,
//                  import_type: 'csv', import_date: '2026-10-03 14:00:00', opening: null, has_history: true,
//                  points: [ { date: '2026-10-01', count: null, import_type: null }, …,
//                            { date: '2026-10-04', count: 284, import_type: 'csv' }, … ] } ] }
