declare module '@ckeditor/ckeditor5-build-classic' {
    const ClassicEditorBuild: unknown;
    export = ClassicEditorBuild;
}

declare module '@ckeditor/ckeditor5-react' {
    import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
    import Event from '@ckeditor/ckeditor5-utils/src/eventinfo';
    import { Editor } from '@ckeditor/ckeditor5-core';
    
    const CKEditor: React.ComponentType<{
        disabled?: boolean;
        editor: typeof ClassicEditor;
        data?: string;
        id?: string;
        config?: object;
        onReady?: (editor: Editor) => void;
        onChange?: (event: Event, editor: Editor) => void;
        onBlur?: (event: Event, editor: Editor) => void;
        onFocus?: (event: Event, editor: Editor) => void;
        onError?: (event: Event, editor: Editor) => void;
    }>;
    
    export { CKEditor };
}