import { Head } from '@inertiajs/react';
import { AppShell } from '@/components/app-shell';
import SearchBar from '@/components/search-bar';
import { home, login, register } from '@/routes';
import { Link, usePage } from '@inertiajs/react';
import type { SharedData } from '@/types';

type PublicLayoutProps = {
    children: React.ReactNode;
    title?: string;
};

export default function PublicLayout({
    children,
    title = 'TechPost',
}: PublicLayoutProps) {
    const { auth } = usePage<SharedData>().props;

    return (
        <AppShell variant="header">
            <header className="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
                <div className="container mx-auto flex h-16 items-center justify-between px-4">
                    <Link href={home()} className="flex items-center space-x-2">
                        <span className="text-xl font-bold">TechPost</span>
                    </Link>
                    <div className="flex flex-1 items-center justify-end space-x-4">
                        <div className="hidden w-full max-w-sm md:block">
                            <SearchBar />
                        </div>
                        <div className="flex items-center gap-2">
                            {auth.user ? (
                                <Link
                                    href="/dashboard"
                                    className="rounded-md px-4 py-2 text-sm font-medium hover:bg-accent"
                                >
                                    Dashboard
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href={login()}
                                        className="rounded-md px-4 py-2 text-sm font-medium hover:bg-accent"
                                    >
                                        Log in
                                    </Link>
                                    <Link
                                        href={register()}
                                        className="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                                    >
                                        Register
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>
                </div>
            </header>
            <main className="flex-1">
                <div className="container mx-auto px-4 py-8">
                    {children}
                </div>
            </main>
            <footer className="border-t bg-muted/50 py-8">
                <div className="container mx-auto px-4">
                    <div className="grid grid-cols-1 gap-8 md:grid-cols-4">
                        <div>
                            <h3 className="mb-4 font-semibold">TechPost</h3>
                            <p className="text-sm text-muted-foreground">
                                Your source for the latest technology news and
                                insights.
                            </p>
                        </div>
                        <div>
                            <h4 className="mb-4 font-semibold">Categories</h4>
                            <ul className="space-y-2 text-sm">
                                <li>
                                    <Link
                                        href="/categories/technology"
                                        className="text-muted-foreground hover:underline"
                                    >
                                        Technology
                                    </Link>
                                </li>
                                <li>
                                    <Link
                                        href="/categories/programming"
                                        className="text-muted-foreground hover:underline"
                                    >
                                        Programming
                                    </Link>
                                </li>
                                <li>
                                    <Link
                                        href="/categories/web-development"
                                        className="text-muted-foreground hover:underline"
                                    >
                                        Web Development
                                    </Link>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h4 className="mb-4 font-semibold">About</h4>
                            <ul className="space-y-2 text-sm">
                                <li>
                                    <Link
                                        href="/about"
                                        className="text-muted-foreground hover:underline"
                                    >
                                        About Us
                                    </Link>
                                </li>
                                <li>
                                    <Link
                                        href="/contact"
                                        className="text-muted-foreground hover:underline"
                                    >
                                        Contact
                                    </Link>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <h4 className="mb-4 font-semibold">Follow Us</h4>
                            <div className="flex space-x-4">
                                <a
                                    href="#"
                                    className="text-muted-foreground hover:text-foreground"
                                    aria-label="Twitter"
                                >
                                    Twitter
                                </a>
                                <a
                                    href="#"
                                    className="text-muted-foreground hover:text-foreground"
                                    aria-label="Facebook"
                                >
                                    Facebook
                                </a>
                                <a
                                    href="#"
                                    className="text-muted-foreground hover:text-foreground"
                                    aria-label="LinkedIn"
                                >
                                    LinkedIn
                                </a>
                            </div>
                        </div>
                    </div>
                    <div className="mt-8 border-t pt-8 text-center text-sm text-muted-foreground">
                        <p>
                            &copy; {new Date().getFullYear()} TechPost. All
                            rights reserved.
                        </p>
                    </div>
                </div>
            </footer>
        </AppShell>
    );
}
