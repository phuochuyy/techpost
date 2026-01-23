import { Card, CardContent, CardFooter, CardHeader } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Link } from '@inertiajs/react';
import { Calendar, Eye, Heart, User } from 'lucide-react';
import { formatDistanceToNow } from 'date-fns';
import type { ReactNode } from 'react';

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
        id?: number;
        name: string;
        slug: string;
    }>;
};

type ArticleCardProps = {
    article: Article;
    variant?: 'default' | 'featured' | 'compact';
};

export default function ArticleCard({
    article,
    variant = 'default',
}: ArticleCardProps) {
    const articleUrl = `/articles/${article.slug}`;
    const categoryUrl = `/categories/${article.category.slug}`;

    if (variant === 'compact') {
        return (
            <Link href={articleUrl} className="block">
                <Card className="h-full transition-shadow hover:shadow-md">
                    <CardHeader className="pb-3">
                        <div className="flex items-center gap-2 text-xs text-muted-foreground">
                            <Link
                                href={categoryUrl}
                                onClick={(e) => e.stopPropagation()}
                                className="hover:underline"
                            >
                                {article.category.name}
                            </Link>
                            <span>•</span>
                            <span>
                                {formatDistanceToNow(
                                    new Date(article.published_at),
                                    { addSuffix: true }
                                )}
                            </span>
                        </div>
                        <h3 className="line-clamp-2 font-semibold leading-tight">
                            {article.title}
                        </h3>
                    </CardHeader>
                    {article.excerpt && (
                        <CardContent className="pt-0">
                            <p className="line-clamp-2 text-sm text-muted-foreground">
                                {article.excerpt}
                            </p>
                        </CardContent>
                    )}
                </Card>
            </Link>
        );
    }

    if (variant === 'featured') {
        return (
            <Link href={articleUrl} className="block">
            <Card className="overflow-hidden transition-shadow hover:shadow-lg">
                {(article.featured_image_url || article.featured_image) && (
                    <div className="relative aspect-video w-full overflow-hidden">
                        <img
                            src={article.featured_image_url || article.featured_image}
                            alt={article.title}
                            className="h-full w-full object-cover"
                        />
                    </div>
                )}
                    <CardHeader>
                        <div className="flex items-center gap-2 text-sm text-muted-foreground">
                            <Link
                                href={categoryUrl}
                                onClick={(e) => e.stopPropagation()}
                                className="hover:underline"
                            >
                                {article.category.name}
                            </Link>
                            <span>•</span>
                            <span>
                                {formatDistanceToNow(
                                    new Date(article.published_at),
                                    { addSuffix: true }
                                )}
                            </span>
                        </div>
                        <h2 className="text-2xl font-bold leading-tight">
                            {article.title}
                        </h2>
                        {article.excerpt && (
                            <p className="line-clamp-2 text-muted-foreground">
                                {article.excerpt}
                            </p>
                        )}
                    </CardHeader>
                    <CardFooter className="flex items-center justify-between gap-4">
                        <div className="flex items-center gap-4 text-sm text-muted-foreground">
                            <div className="flex items-center gap-1">
                                <User className="h-4 w-4" />
                                <span>{article.author.name}</span>
                            </div>
                            <div className="flex items-center gap-1">
                                <Eye className="h-4 w-4" />
                                <span>{article.views_count}</span>
                            </div>
                            <div className="flex items-center gap-1">
                                <Heart className="h-4 w-4" />
                                <span>{article.likes_count}</span>
                            </div>
                        </div>
                        {article.tags && article.tags.length > 0 && (
                            <div className="flex flex-wrap gap-1">
                                {article.tags.slice(0, 3).map((tag, index) => (
                                    <Badge
                                        key={tag.id || index}
                                        variant="secondary"
                                        className="text-xs"
                                    >
                                        {tag.name}
                                    </Badge>
                                ))}
                            </div>
                        )}
                    </CardFooter>
                </Card>
            </Link>
        );
    }

    return (
        <Link href={articleUrl} className="block">
            <Card className="h-full transition-shadow hover:shadow-md">
                    {(article.featured_image_url || article.featured_image) && (
                        <div className="relative aspect-video w-full overflow-hidden rounded-t-xl">
                            <img
                                src={article.featured_image_url || article.featured_image}
                                alt={article.title}
                                className="h-full w-full object-cover"
                            />
                        </div>
                    )}
                <CardHeader>
                    <div className="flex items-center gap-2 text-xs text-muted-foreground">
                        <Link
                            href={categoryUrl}
                            onClick={(e) => e.stopPropagation()}
                            className="hover:underline"
                        >
                            {article.category.name}
                        </Link>
                        <span>•</span>
                        <div className="flex items-center gap-1">
                            <Calendar className="h-3 w-3" />
                            <span>
                                {formatDistanceToNow(
                                    new Date(article.published_at),
                                    { addSuffix: true }
                                )}
                            </span>
                        </div>
                    </div>
                    <h3 className="line-clamp-2 font-semibold leading-tight">
                        {article.title}
                    </h3>
                    {article.excerpt && (
                        <p className="line-clamp-2 text-sm text-muted-foreground">
                            {article.excerpt}
                        </p>
                    )}
                </CardHeader>
                <CardFooter className="flex items-center justify-between gap-4 pt-0">
                    <div className="flex items-center gap-3 text-xs text-muted-foreground">
                        <div className="flex items-center gap-1">
                            <User className="h-3 w-3" />
                            <span>{article.author.name}</span>
                        </div>
                        <div className="flex items-center gap-1">
                            <Eye className="h-3 w-3" />
                            <span>{article.views_count}</span>
                        </div>
                    </div>
                </CardFooter>
            </Card>
        </Link>
    );
}
