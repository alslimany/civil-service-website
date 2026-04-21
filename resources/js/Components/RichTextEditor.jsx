import axios from 'axios';
import { useEffect, useRef, useState } from 'react';

const actions = [
    { command: 'bold', label: 'B' },
    { command: 'italic', label: 'I' },
    { command: 'underline', label: 'U' },
    { command: 'insertUnorderedList', label: '•' },
    { command: 'insertOrderedList', label: '1.' },
    { command: 'formatBlock', value: 'h3', label: 'H3' },
    { command: 'formatBlock', value: 'blockquote', label: '"' },
];

export default function RichTextEditor({ value, onChange, dir = 'ltr', uploadUrl = null }) {
    const editorRef = useRef(null);
    const imageInputRef = useRef(null);
    const [uploading, setUploading] = useState(false);

    useEffect(() => {
        if (editorRef.current && editorRef.current.innerHTML !== value) {
            editorRef.current.innerHTML = value || '';
        }
    }, [value]);

    const runCommand = (command, commandValue) => {
        document.execCommand(command, false, commandValue);
        onChange(editorRef.current.innerHTML);
    };

    const uploadImage = async (file) => {
        if (!file || !uploadUrl) {
            return;
        }

        setUploading(true);

        try {
            const payload = new FormData();
            payload.append('image', file);

            const response = await axios.post(uploadUrl, payload, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });

            document.execCommand('insertImage', false, response.data.url);
            onChange(editorRef.current.innerHTML);
        } finally {
            setUploading(false);
            if (imageInputRef.current) {
                imageInputRef.current.value = '';
            }
        }
    };

    return (
        <div className="mt-2 rounded-3xl border border-slate-200 bg-white">
            <div className="flex flex-wrap gap-2 border-b border-slate-200 p-3">
                {actions.map((action) => (
                    <button
                        key={action.label}
                        type="button"
                        onClick={() => runCommand(action.command, action.value)}
                        className="rounded-full border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-700"
                    >
                        {action.label}
                    </button>
                ))}
                {uploadUrl ? (
                    <>
                        <button
                            type="button"
                            onClick={() => imageInputRef.current?.click()}
                            className="rounded-full border border-slate-200 px-3 py-1 text-sm font-semibold text-slate-700"
                        >
                            {uploading ? 'Uploading...' : 'Image'}
                        </button>
                        <input
                            ref={imageInputRef}
                            type="file"
                            accept="image/*"
                            className="hidden"
                            onChange={(event) => uploadImage(event.target.files?.[0])}
                        />
                    </>
                ) : null}
            </div>
            <div
                ref={editorRef}
                dir={dir}
                contentEditable
                suppressContentEditableWarning
                onInput={() => onChange(editorRef.current.innerHTML)}
                className="min-h-[220px] p-4 text-sm leading-7 outline-none [&_blockquote]:border-s-4 [&_blockquote]:border-amber-300 [&_blockquote]:ps-4 [&_img]:my-4 [&_img]:rounded-2xl [&_img]:shadow-md"
            />
        </div>
    );
}
