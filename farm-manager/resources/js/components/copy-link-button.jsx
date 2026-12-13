import { Button } from '@/components/ui/button';
import { Check, Copy } from 'lucide-react';
import { useState } from 'react';

export default function CopyLinkButton({ url, className = '' }) {
    const [isCopied, setIsCopied] = useState(false);

    async function copy() {
        try {
            await navigator.clipboard.writeText(url);
            setIsCopied(true);
            setTimeout(() => setIsCopied(false), 2000);
        } catch {
            window.prompt('Копирайте линка към поканата:', url);
        }
    }

    return (
        <Button type="button" variant="outline" size="sm" onClick={copy} className={className}>
            {isCopied ? <Check /> : <Copy />}
            {isCopied ? 'Копирано' : 'Копирай линка'}
        </Button>
    );
}
