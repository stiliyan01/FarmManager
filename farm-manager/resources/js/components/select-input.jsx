import { cn } from '@/lib/utils';

export default function SelectInput({ className = '', children, ...props }) {
    return (
        <select
            className={cn(
                'border-input focus-visible:ring-ring h-11 w-full rounded-md border bg-white px-3 text-base focus-visible:ring-2 focus-visible:outline-hidden md:text-sm',
                className,
            )}
            {...props}
        >
            {children}
        </select>
    );
}
