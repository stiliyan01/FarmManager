import { cn } from '@/lib/utils';

export default function Panel({ title, className = '', children }) {
    return (
        <section className={cn('bg-card rounded-lg border p-4 sm:p-5', className)}>
            {title && <h2 className="mb-3 text-base font-semibold">{title}</h2>}
            {children}
        </section>
    );
}
