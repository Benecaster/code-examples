// Give your add-on screen a formatted-text field with Benecaster's editor

function OutlineField( { value, onChange } ) {
    const ext = window.BenecasterExtensions ?? {};
    if ( ! ext.RichTextEditor || ( ext.richTextEditorVersion ?? 0 ) < 1 ) {
        return <textarea value={ value } onChange={ ( e ) => onChange( e.target.value ) } />;
    }
    const Editor = ext.RichTextEditor;
    return <Editor value={ value } onChange={ onChange } placeholder="Outline the episode…" />;
}
