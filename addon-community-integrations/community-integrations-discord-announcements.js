// Read where an episode was announced on Discord, and announce it now, as the episode editor's Community tab does

// Your own admin screen: announce episode 42 now, then say where it went.
const root = window.benecasterAdmin.apiUrl.replace( /benecaster\/v1\/?$/, '' );
const res  = await fetch( `${ root }benecaster-community-integrations/v1/episodes/42/community/discord/announce`, {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'X-WP-Nonce': window.benecasterAdmin.nonce },
} );
const body = await res.json();
if ( ! res.ok ) throw new Error( body.message ); // a refusal in words
console.log( body.discord.main.posted_at ); // UTC
