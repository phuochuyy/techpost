import ArticleCard from '@/components/article-card';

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
};

type PopularArticlesProps = {
    articles: Article[];
};

export default function PopularArticles({
    articles,
}: PopularArticlesProps) {
    if (articles.length === 0) {
        return null;
    }

    return (
        <div className="mb-8">
            <h3 className="mb-4 text-lg font-semibold">Popular Articles</h3>
            <div className="space-y-4">
                {articles.map((article) => (
                    <ArticleCard
                        key={article.id}
                        article={article}
                        variant="compact"
                    />
                ))}
            </div>
        </div>
    );
}
