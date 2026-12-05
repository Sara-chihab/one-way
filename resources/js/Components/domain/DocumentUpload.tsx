import { useRef, useState } from 'react';

type Props = { name: string; label: string; hint?: string; error?: string; onChange: (file: File | null) => void };

export default function DocumentUpload({ name, label, hint, error, onChange }: Props) {
    const inputRef = useRef<HTMLInputElement>(null);
    const [file, setFile] = useState<File | null>(null);

    const select = (f: File | null) => { setFile(f); onChange(f); };

    return (
        <div className={`rounded-2xl border-2 border-dashed bg-white p-5 ${error ? 'border-red-500' : 'border-blue-300'}`}
             onDragOver={(e) => e.preventDefault()}
             onDrop={(e) => { e.preventDefault(); select(e.dataTransfer.files[0] ?? null); }}>
            <input ref={inputRef} type="file" name={name} accept="application/pdf,image/jpeg,image/png" className="hidden"
                   onChange={(e) => select(e.target.files?.[0] ?? null)} />
            <div className="flex items-center gap-4">
                <div className="grid h-12 w-12 place-items-center rounded-xl bg-blue-600 text-white">⌗</div>
                <div className="flex-1">
                    <p className="font-bold text-navy-900">{label}</p>
                    <p className="text-sm text-slate-500">{file ? `${file.name} (${Math.round(file.size / 1024)} Ko)` : hint ?? 'PDF, JPG ou PNG, 5 Mo max'}</p>
                </div>
                <button type="button" onClick={() => inputRef.current?.click()}
                        className="rounded-lg bg-navy-900 px-4 py-2 text-sm font-semibold text-white">
                    {file ? 'Remplacer' : 'Choisir'}
                </button>
            </div>
            {error && <p className="mt-2 text-sm text-red-600">{error}</p>}
        </div>
    );
}
