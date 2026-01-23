import ArticleCard from '@/components/article-card';
import CategoryCard from '@/components/category-card';
import CategorySidebar from '@/components/category-sidebar';
import FeaturedArticle from '@/components/featured-article';
import PopularArticles from '@/components/popular-articles';
import PublicLayout from '@/layouts/public-layout';
import { Head } from '@inertiajs/react';

type Article = {
    id: number;
    title: string;
    slug: string;
    excerpt?: string;
    featured_image?: string;
    featured_image_url?: string;
    published_at: string;
    views_count: number;
    likes_count: number;
    category: {
        name: string;
        slug: string;
    };
    author: {
        name: string;
    };
    tags?: Array<{
        id: number;
        name: string;
        slug: string;
    }>;
};

type Category = {
    id: number;
    name: string;
    slug: string;
    description?: string;
    image?: string;
    image_url?: string;
    published_articles_count?: number;
};

type HomeProps = {
    featuredArticle: Article | null;
    latestArticles: Article[];
    popularArticles: Article[];
    categories: Category[];
    popularCategories: Category[];
};

export default function Home({
    featuredArticle,
    latestArticles,
    popularArticles,
    categories,
    popularCategories,
}: HomeProps) {
    return (
        <PublicLayout>
            <Head title="Home" />
            <div className="grid grid-cols-1 gap-8 lg:grid-cols-12">
                {/* Main Content */}
                <div className="lg:col-span-8">
                    {/* Hero Section - Featured Article */}
                    <FeaturedArticle article={featuredArticle} />

                    {/* Latest Articles */}
                    <div className="mb-8">
                        <div className="mb-4 flex items-center justify-between">
                            <h2 className="text-2xl font-bold">Latest Articles</h2>
                        </div>
                        <div className="grid grid-cols-1 gap-6 md:grid-cols-2">
                            {latestArticles.map((article) => (
                                <ArticleCard
                                    key={article.id}
                                    article={article}
                                />
                            ))}
                        </div>
                    </div>

                    {/* Categories Grid */}
                    {categories.length > 0 && (
                        <div className="mb-8">
                            <div className="mb-4 flex items-center justify-between">
                                <h2 className="text-2xl font-bold">Categories</h2>
                            </div>
                            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                                {categories.map((category) => (
                                    <CategoryCard
                                        key={category.id}
                                        category={category}
                                    />
                                ))}
                            </div>
                        </div>
                    )}
                </div>

                {/* Sidebar */}
                <div className="lg:col-span-4">
                    <div className="space-y-6">
                        {/* Popular Articles Sidebar */}
                        <PopularArticles articles={popularArticles} />

                        {/* Popular Categories Sidebar */}
                        <CategorySidebar
                            categories={popularCategories}
                            title="Popular Categories"
                        />
                    </div>
                </div>
            </div>
        </PublicLayout>
    );
}
