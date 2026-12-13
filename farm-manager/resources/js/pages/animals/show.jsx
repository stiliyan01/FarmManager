import AnimalFacts from '@/components/animal/animal-facts';
import EventTimeline from '@/components/animal/event-timeline';
import OffspringList from '@/components/animal/offspring-list';
import QuarantineBanner from '@/components/animal/quarantine-banner';
import StatusForm from '@/components/animal/status-form';
import UpcomingVaccinations from '@/components/animal/upcoming-vaccinations';
import WeightList from '@/components/animal/weight-list';
import Pill from '@/components/pill';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import { animalStatusColors } from '@/lib/colors';
import { Head, Link } from '@inertiajs/react';
import { useState } from 'react';

const tabs = [
    { key: 'history', title: 'Ветеринарна история', shortTitle: 'История' },
    { key: 'vaccinations', title: 'Ваксинации' },
    { key: 'weights', title: 'Тегло' },
    { key: 'offspring', title: 'Потомство' },
];

function tabClass(isActive) {
    if (isActive) {
        return 'bg-card text-accent-foreground @lg:border-primary h-10 rounded-md px-3 font-semibold shadow-sm @lg:h-11 @lg:rounded-none @lg:border-b-2 @lg:bg-transparent @lg:px-3.5 @lg:whitespace-nowrap @lg:shadow-none';
    }

    return 'text-muted-foreground hover:text-foreground h-10 rounded-md px-3 @lg:h-11 @lg:rounded-none @lg:border-b-2 @lg:border-transparent @lg:px-3.5 @lg:whitespace-nowrap';
}

export default function AnimalShow({ farm, animal, quarantine, events, vaccinations, weights, offspring, canEdit, canAddVetEvent }) {
    const [activeTab, setActiveTab] = useState('history');
    const [isStatusFormOpen, setIsStatusFormOpen] = useState(false);

    const vaccinationEvents = events.filter((event) => event.type === 'vaccination');

    const description = [animal.species, animal.breed, animal.sex_label, animal.age].filter(Boolean).join(' · ');

    return (
        <AppLayout farm={farm}>
            <Head title={animal.ear_tag} />

            <div className="text-muted-foreground mb-4 text-[13px]">
                <Link href={route('farms.show', farm.id)} className="text-primary">
                    {farm.name}
                </Link>
                {' / '}
                <Link href={route('farms.animals.index', farm.id)} className="text-primary">
                    Животни
                </Link>
                {' / '}
                {animal.ear_tag}
            </div>

            <header className="mb-5 flex flex-wrap items-start justify-between gap-4">
                <div className="min-w-0">
                    <div className="flex flex-wrap items-center gap-2.5">
                        <h1 className="text-2xl font-bold tracking-tight md:text-[28px]">{animal.ear_tag}</h1>
                        <Pill color={animalStatusColors[animal.status]}>{animal.status_label}</Pill>
                    </div>
                    <div className="mt-1.5 text-gray-700">{description}</div>
                </div>

                <div className="flex flex-wrap gap-2.5">
                    {canEdit && animal.is_active && (
                        <Button variant="outline" onClick={() => setIsStatusFormOpen(true)}>
                            Промени статус
                        </Button>
                    )}

                    {canAddVetEvent && animal.is_active && (
                        <Button asChild>
                            <Link href={route('farms.vet-events.create', { farm: farm.id, animal_id: animal.id })}>+ Нов запис</Link>
                        </Button>
                    )}
                </div>
            </header>

            {isStatusFormOpen && <StatusForm animal={animal} onClose={() => setIsStatusFormOpen(false)} />}

            {quarantine && <QuarantineBanner quarantine={quarantine} />}

            <div className="flex flex-wrap items-start gap-4">
                <section className="bg-card @container min-w-0 flex-[2_1_480px] rounded-lg border px-4 pt-2 pb-5 sm:px-5">
                    <div
                        role="tablist"
                        className="bg-muted mt-2 grid grid-cols-2 gap-1 rounded-lg p-1 @lg:mt-0 @lg:flex @lg:rounded-none @lg:border-b @lg:bg-transparent @lg:p-0"
                    >
                        {tabs.map((tab) => (
                            <button
                                key={tab.key}
                                type="button"
                                role="tab"
                                aria-selected={activeTab === tab.key}
                                onClick={() => setActiveTab(tab.key)}
                                className={tabClass(activeTab === tab.key)}
                            >
                                {tab.shortTitle ? (
                                    <>
                                        <span className="@lg:hidden">{tab.shortTitle}</span>
                                        <span className="hidden @lg:inline">{tab.title}</span>
                                    </>
                                ) : (
                                    tab.title
                                )}
                            </button>
                        ))}
                    </div>

                    {activeTab === 'history' && <EventTimeline events={events} />}
                    {activeTab === 'vaccinations' && <EventTimeline events={vaccinationEvents} />}
                    {activeTab === 'weights' && <WeightList animal={animal} weights={weights} canEdit={canEdit} />}
                    {activeTab === 'offspring' && <OffspringList farm={farm} animal={animal} offspring={offspring} canEdit={canEdit} />}
                </section>

                <aside className="flex min-w-0 flex-[1_1_280px] flex-col gap-4">
                    <AnimalFacts farm={farm} animal={animal} lastWeight={weights[0]} />
                    {animal.is_active && <UpcomingVaccinations vaccinations={vaccinations} />}
                </aside>
            </div>
        </AppLayout>
    );
}
