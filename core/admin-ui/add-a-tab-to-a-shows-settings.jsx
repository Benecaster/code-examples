// Add an add-on tab to one show's settings

// my-addon/resources/js/admin.jsx — enqueued with 'benecaster-admin' as a dependency
// and built with Benecaster's React runtime mapped as externals.
import { useQuery } from '@tanstack/react-query';

const MySettingsTab = ( { showId, setDirty } ) => {
    const { data } = useQuery( {
        queryKey: [ 'my-addon-settings', showId ],
        queryFn:  () => window.wp.apiFetch( { path: `/my-addon/v1/shows/${ showId }/settings` } ),
    } );
    const [ apiKey, setApiKey ] = React.useState( '' );

    React.useEffect( () => { if ( data ) setApiKey( data.api_key ); }, [ data ] );

    // Compare with what is saved, never "something was typed": typed back
    // to the saved value, the dot must go.
    const dirty = data !== undefined && apiKey !== data.api_key;
    React.useEffect( () => { setDirty( dirty ); }, [ dirty, setDirty ] );

    // …an input bound to apiKey, and a Save button that writes it and, on
    // success, refetches `data`, which clears the dot.
    return <div className="bc-space-y-4">{ /* … */ }</div>;
};

wp.domReady( () => {
    window.BenecasterExtensions?.registerFill( 'BenecasterShowSettingsPage_my-addon', MySettingsTab );
} );
