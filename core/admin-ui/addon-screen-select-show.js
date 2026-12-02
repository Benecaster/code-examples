// Open another show's record on your add-on screen

// Inside your BenecasterAddonScreen_my-screen fill, given { showId, path, navigate }.
React.useEffect( () => {
    const match = /^episode\/(\d+)$/.exec( path );
    if ( ! match ) return;
    fetch( `/wp-json/benecaster/v1/episodes/${ match[ 1 ] }`, { headers: { 'X-WP-Nonce': window.benecasterAdmin.nonce } } )
        .then( ( r ) => r.json() )
        .then( ( episode ) => {
            if ( episode.show_id && episode.show_id !== showId ) {
                window.BenecasterExtensions.selectShow( episode.show_id ); // false if they kept unsaved edits
            }
        } );
}, [ path, showId ] );
