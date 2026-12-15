// Read a show's episodes as the Content Calendar draws them, over REST

// From an admin screen, with core's nonce: the episodes on this show's calendar in May.
const root = benecasterAdmin.apiUrl.replace( /benecaster\/v1\/?$/, '' );
const { items } = await ( await fetch( `${ root }benecaster-content-calendar/v1/shows/${ showId }/schedule?from=2040-05-01&to=2040-05-31`, {
    credentials: 'same-origin',
    headers: { 'X-WP-Nonce': benecasterAdmin.nonce },
} ) ).json();
items.forEach( ( e ) => console.log( e.publish_date, e.title, e.audience, e.tiers.map( ( t ) => `${ t.name } ${ t.date }` ) ) );
