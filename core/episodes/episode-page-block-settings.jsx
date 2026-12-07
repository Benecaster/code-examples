// Give your Episode Page block its own settings

// Your add-on's admin script. React comes from core's runtime (map it as an external).
const SponsorBlockSettings = ( { config, onConfigChange } ) => (
    <>
        <label>
            Disclosure style
            <select
                value={ config.style ?? 'text' }
                onChange={ ( e ) => onConfigChange( 'style', e.target.value ) }
            >
                <option value="text">Text</option>
                <option value="logo">Logo</option>
                <option value="both">Text and logo</option>
            </select>
        </label>
        <label>
            <input
                type="checkbox"
                checked={ config.show_rate === true }
                onChange={ ( e ) => onConfigChange( 'show_rate', e.target.checked ) }
            />
            Show each sponsor's rate
        </label>
    </>
);
window.BenecasterExtensions?.registerFill?.( 'BenecasterEpisodePageBlockSettings_sponsors', SponsorBlockSettings );
