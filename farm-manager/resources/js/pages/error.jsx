import AppLogoIcon from '@/components/app-logo-icon';
import { Button } from '@/components/ui/button';
import { Head, Link } from '@inertiajs/react';

const messages = {
    403: {
        title: 'Нямате достъп',
        description: 'Тази страница или действие не е разрешено за вашия профил.',
    },
    404: {
        title: 'Страницата не е намерена',
        description: 'Адресът е грешен или записът вече не съществува.',
    },
    419: {
        title: 'Сесията изтече',
        description: 'Страницата е стояла отворена твърде дълго. Презаредете я и опитайте отново.',
    },
    429: {
        title: 'Твърде много опити',
        description: 'Изчакайте малко и опитайте отново.',
    },
    500: {
        title: 'Възникна грешка',
        description: 'Нещо се обърка в системата. Опитайте отново след малко.',
    },
    503: {
        title: 'Системата временно не е достъпна',
        description: 'В момента се извършва поддръжка. Опитайте отново след няколко минути.',
    },
};

export default function ErrorPage({ status }) {
    const message = messages[status] ?? messages[500];

    return (
        <div className="flex min-h-svh flex-col items-center justify-center p-6 md:p-10">
            <Head title={message.title} />

            <div className="flex w-full max-w-md flex-col items-center gap-8">
                <Link href="/" className="bg-menu-farm flex items-center gap-2.5 rounded-lg px-4 py-2.5 text-white">
                    <AppLogoIcon className="size-7 text-[#8FD1A8]" />
                    <span className="text-lg font-bold tracking-tight">Стадо</span>
                </Link>

                <div className="bg-card w-full rounded-lg border p-6 text-center sm:p-8">
                    <div className="text-primary text-5xl font-bold tracking-tight">{status}</div>
                    <h1 className="mt-3 text-xl font-semibold">{message.title}</h1>
                    <p className="text-muted-foreground mt-2">{message.description}</p>

                    <div className="mt-6 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                        <Button asChild>
                            <Link href="/">Към началната страница</Link>
                        </Button>
                        <Button variant="outline" onClick={() => window.history.back()}>
                            Назад
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    );
}
