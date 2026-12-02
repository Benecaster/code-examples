// Read how many subscribers have connected Discord, per show, as the Analytics screen's Community panel does

// Your own admin screen: the show's connected-subscriber count.
const root = window.benecasterAdmin.apiUrl.replace( /benecaster\/v1\/?$/, '' );
const res  = await fetch( `${ root }benecaster-community-integrations/v1/analytics/discord?show_id=${ showId }`, {
    credentials: 'same-origin',
    headers: { 'X-WP-Nonce': window.benecasterAdmin.nonce },
} );
const { rows } = await res.json();
const count = rows[ 0 ]?.set_up ? rows[ 0 ].connected : null; // null: Discord not set up
