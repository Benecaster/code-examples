// Tell whether a show's Content Calendar changed since you last read it

// Read the schedule again only when the show's calendar has changed.
const root = benecasterAdmin.apiUrl.replace( /benecaster\/v1\/?$/, '' );
let held = null;
async function refreshIfChanged( showId, reread ) {
    const { stamp } = await ( await fetch( `${ root }benecaster-content-calendar/v1/shows/${ showId }/schedule/stamp`, {
        credentials: 'same-origin',
        headers: { 'X-WP-Nonce': benecasterAdmin.nonce },
    } ) ).json();
    if ( stamp !== held ) {
        held = stamp;
        await reread();
    }
}
