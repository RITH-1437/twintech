import { createFileRoute, Link, notFound } from "@tanstack/react-router";
import { ArrowLeft, Clock } from "lucide-react";
import { SiteLayout } from "@/components/site/site-layout";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Separator } from "@/components/ui/separator";
import { useBlogPost, useBlogPosts } from "@/hooks/queries/use-content";
import { seo } from "@/lib/seo";

export const Route = createFileRoute("/blog/$slug")({
  head: ({ params }) => ({
    meta: [
      { title: `${params.slug} — TwinTech Blog` },
      { name: "description", content: "TwinTech blog article." },
    ],
  }),
  component: BlogDetail,
});

function BlogDetail() {
  const { slug } = Route.useParams();
  const { data: post, isLoading } = useBlogPost(slug);
  const { data: posts } = useBlogPosts();
  const others = (posts ?? []).filter((p) => p.slug !== slug).slice(0, 3);

  if (isLoading) {
    return (
      <SiteLayout>
        <div className="mx-auto w-full max-w-3xl px-6 py-14">
          <div className="h-6 w-24 animate-pulse rounded bg-muted" />
          <div className="mt-6 h-10 w-3/4 animate-pulse rounded bg-muted" />
          <div className="mt-4 h-4 w-40 animate-pulse rounded bg-muted" />
          <Separator className="my-8" />
          <div className="space-y-4">
            {Array.from({ length: 6 }).map((_, i) => (
              <div key={i} className="h-4 animate-pulse rounded bg-muted" />
            ))}
          </div>
        </div>
      </SiteLayout>
    );
  }

  if (!post) throw notFound();

  const paragraphs = (post.body_md ?? "").split(/\n{2,}/).filter(Boolean);

  return (
    <SiteLayout>
      <article className="mx-auto w-full max-w-3xl px-6 py-14">
        <Button variant="ghost" size="sm" className="mb-6 -ml-2" asChild>
          <Link to="/blog">
            <ArrowLeft /> All articles
          </Link>
        </Button>
        {post.category ? <Badge variant="soft">{post.category}</Badge> : null}
        <h1 className="mt-4 text-3xl leading-tight font-semibold tracking-tight text-foreground sm:text-4xl">
          {post.title}
        </h1>
        <p className="mt-4 flex items-center gap-3 text-xs text-muted-foreground">
          {post.published_at ? new Date(post.published_at).toLocaleDateString() : ""}
          <span className="flex items-center gap-1">
            <Clock className="size-3.5" /> {post.read_minutes ?? 0} min read
          </span>
          {post.author_name ? <span>by {post.author_name}</span> : null}
        </p>
        <Separator className="my-8" />
        <div className="space-y-5 text-[0.95rem] leading-relaxed text-muted-foreground">
          {post.excerpt ? (
            <p className="text-lg leading-relaxed text-foreground">{post.excerpt}</p>
          ) : null}
          {paragraphs.map((p, i) => (
            <p key={i}>{p}</p>
          ))}
        </div>
      </article>

      <div className="border-t border-border bg-card">
        <div className="mx-auto w-full max-w-6xl px-6 py-14">
          <h2 className="text-xl font-semibold tracking-tight text-foreground">Keep reading</h2>
          <div className="mt-6 grid gap-5 md:grid-cols-3">
            {others.map((p) => (
              <Link
                key={p.slug}
                to="/blog/$slug"
                params={{ slug: p.slug }}
                className="surface-panel hover-lift p-6"
              >
                {p.category ? <Badge variant="outline">{p.category}</Badge> : null}
                <h3 className="mt-3 text-sm font-semibold text-foreground">{p.title}</h3>
                <p className="mt-2 text-xs text-muted-foreground">
                  {p.published_at ? new Date(p.published_at).toLocaleDateString() : ""} ·{" "}
                  {p.read_minutes ?? 0} min read
                </p>
              </Link>
            ))}
          </div>
        </div>
      </div>
    </SiteLayout>
  );
}
