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
    tags?: Array<{
        id: number;
        name: string;
        slug: string;
    }>;
};

type FeaturedArticleProps = {
    article: Article | null;
};

export default function FeaturedArticle({ article }: FeaturedArticleProps) {
    if (!article) {
        return null;
    }

    return (
        <div className="mb-8">
            <div className="mb-4 flex items-center justify-between">
                <h2 className="text-2xl font-bold">Featured Article</h2>
            </div>
            <ArticleCard article={article} variant="featured" />
        </div>
    );
}
