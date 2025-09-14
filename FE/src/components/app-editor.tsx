/* eslint-disable @typescript-eslint/no-unused-vars */
import { CKEditor } from '@ckeditor/ckeditor5-react';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import { memo } from 'react';

interface CKEditorComponentProps {
    className?: string,
    onChange: (data: string) => void,
    value: string
}

const AppEditor = ({
    className,
    onChange,
    value
}: CKEditorComponentProps) => {
    
    
    return (
        <div className={`editor-container ${className}`}>
            <CKEditor
                editor={ClassicEditor}
                data={value}
                config={{
                    toolbar: [
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        'link',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'outdent',
                        'indent',
                        '|',
                        'imageUpload',
                        'blockQuote',
                        'insertTable',
                        'mediaEmbed',
                        'undo',
                        'redo'
                    ]
                }}
                onReady={(editor) => {
                    // console.log('Editor is ready to use!', editor);
                }}
                onChange={(_event, editor) => {
                    const data = editor.getData();
                    onChange(data)
                }}
                onBlur={(_event, editor) => {
                    // console.log('Blur.', editor);
                }}
                onFocus={(_event, editor) => {
                    // console.log('Focus.', editor);
                }}
            />
        </div>
    );
};

export default memo(AppEditor);