import CategoryCard from '@/components/category-card';
import { Card, CardContent, CardHeader } from '@/components/ui/card';

type Category = {
    id: number;
    name: string;
    slug: string;
    description?: string;
    image?: string;
    published_articles_count?: number;
};

type CategorySidebarProps = {
    categories: Category[];
    title?: string;
};

export default function CategorySidebar({
    categories,
    title = 'Popular Categories',
}: CategorySidebarProps) {
    if (categories.length === 0) {
        return null;
    }

    return (
        <Card>
            <CardHeader>
                <h3 className="font-semibold">{title}</h3>
            </CardHeader>
            <CardContent>
                <div className="space-y-2">
                    {categories.map((category) => (
                        <CategoryCard
                            key={category.id}
                            category={category}
                            variant="compact"
                        />
                    ))}
                </div>
            </CardContent>
        </Card>
    );
}
