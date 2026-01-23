import { Card, CardContent, CardHeader } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Link } from '@inertiajs/react';
import { FileText } from 'lucide-react';

type Category = {
    id: number;
    name: string;
    slug: string;
    description?: string;
    image?: string;
    image_url?: string;
    published_articles_count?: number;
};

type CategoryCardProps = {
    category: Category;
    variant?: 'default' | 'compact';
};

export default function CategoryCard({
    category,
    variant = 'default',
}: CategoryCardProps) {
    const categoryUrl = `/categories/${category.slug}`;

    if (variant === 'compact') {
        return (
            <Link href={categoryUrl} className="block">
                <Card className="transition-shadow hover:shadow-md">
                    <CardHeader className="pb-3">
                        <div className="flex items-center gap-2">
                            <FileText className="h-4 w-4 text-muted-foreground" />
                            <h3 className="font-semibold">{category.name}</h3>
                            {category.published_articles_count !== undefined && (
                                <Badge variant="secondary" className="ml-auto">
                                    {category.published_articles_count}
                                </Badge>
                            )}
                        </div>
                    </CardHeader>
                </Card>
            </Link>
        );
    }

    return (
        <Link href={categoryUrl} className="block">
            <Card className="h-full transition-shadow hover:shadow-md">
                {(category.image_url || category.image) && (
                    <div className="relative aspect-video w-full overflow-hidden rounded-t-xl">
                        <img
                            src={category.image_url || category.image}
                            alt={category.name}
                            className="h-full w-full object-cover"
                        />
                    </div>
                )}
                <CardHeader>
                    <div className="flex items-center justify-between">
                        <h3 className="font-semibold">{category.name}</h3>
                        {category.published_articles_count !== undefined && (
                            <Badge variant="secondary">
                                {category.published_articles_count} articles
                            </Badge>
                        )}
                    </div>
                    {category.description && (
                        <p className="line-clamp-2 text-sm text-muted-foreground">
                            {category.description}
                        </p>
                    )}
                </CardHeader>
            </Card>
        </Link>
    );
}
