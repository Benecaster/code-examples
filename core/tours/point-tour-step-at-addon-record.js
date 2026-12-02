// Point a tour step at one record on your add-on screen

window.BenecasterExtensions.registerAddonScreenLookup( 'my-screen', async ( showId ) => {
    const res = await fetch( `/wp-json/my-addon/v1/shows/${ showId }/newest-draft`, { headers: { 'X-WP-Nonce': window.benecasterAdmin.nonce } } );
    const body = res.ok ? await res.json() : null;
    return body?.episode_id ? `episode/${ body.episode_id }` : null; // null drops the step
} );

window.BenecasterExtensions.tours.push( {
    id: 'my-addon', label: 'My Add-on Tour',
    steps: [ { id: 'plan', target: '[data-tour="my-addon-plan"]', screen: 'addon-record:my-screen', title: 'The plan', content: '…' } ],
} );
