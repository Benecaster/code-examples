// Store an add-on's fields for a reference typed inline in the episode editor

const pending = new Map(); // reference.client_key → fields typed before the row had a reference_id

window.addEventListener( 'benecaster:episode-saved', async ( event ) => {
    const { references } = event.detail;
    for ( const { clientKey, referenceId } of references ) {
        const fields = pending.get( clientKey );
        if ( fields ) {
            await window.wp.apiFetch( { path: `/my-addon/v1/references/${ referenceId }`, method: 'PUT', data: fields } );
            pending.delete( clientKey );
        }
    }
} );

const MyReferenceFields = ( { reference } ) => {
    // While reference.reference_id is null, keep what is typed in pending.set( reference.client_key, … ).
    // Once it has one, save straight to /my-addon/v1/references/{reference_id}.
};

wp.domReady( () => window.BenecasterExtensions?.registerFill( 'BenecasterEpisodeReferenceRow', MyReferenceFields ) );
