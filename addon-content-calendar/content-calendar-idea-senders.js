// Read or set the addresses a show takes ideas from by email

// On a Benecaster admin page, signed in as an administrator: the addresses that can send ideas.
const { senders } = await wp.apiFetch( {
    path: `/benecaster-content-calendar/v1/shows/${ showId }/capture/senders`,
} );
const confirmed = senders.filter( ( sender ) => sender.status === 'confirmed' ).map( ( sender ) => sender.email );
