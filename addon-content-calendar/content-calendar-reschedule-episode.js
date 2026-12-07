// Move an episode's date the way the Content Calendar's drag does, over REST

// Move episode 123's publish date to 14 May, keeping its time; its tier dates move with it.
const root = benecasterAdmin.apiUrl.replace( /benecaster\/v1\/?$/, '' );
const response = await fetch( `${ root }benecaster-content-calendar/v1/shows/${ showId }/episodes/123/reschedule?_locale=user`, {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': benecasterAdmin.nonce },
    body: JSON.stringify( { date: '2040-05-14', time: '09:00', tier: '' } ),
} );
if ( ! response.ok ) {
    const { message } = await response.json(); // Benecaster's reason, e.g. a refused publish check
    console.warn( message );
}
