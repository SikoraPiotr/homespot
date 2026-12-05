import { MediaImage } from "@/components/atoms/MediaImage/MediaImage";
import { cn } from "@/lib/cn";

type PageHeroProps = {
  eyebrow: string;
  title: string;
  lead?: string;
  leadScript?: boolean;
  imageSrc: string;
  imageAlt: string;
  variant?: "default" | "team";
  /** Preferred soft break after this many words (rest stays on next line if needed). */
  titleBreakAfter?: number;
};

function TitleWithPreferredBreak({ title, breakAfter }: { title: string; breakAfter?: number }) {
  if (!breakAfter || breakAfter < 1) {
    return <>{title}</>;
  }

  const words = title.trim().split(/\s+/);
  if (words.length <= breakAfter) {
    return <>{title}</>;
  }

  const first = words.slice(0, breakAfter).join("\u00A0");
  const rest = words.slice(breakAfter).join("\u00A0");

  return (
    <>
      <span className="page-hero__title-segment">{first}</span>{" "}
      <span className="page-hero__title-segment">{rest}</span>
    </>
  );
}

function ScriptLead({ text }: { text: string }) {
  // Keep script leads on one line when possible; only break between words as last resort.
  const compacted = text.trim().replace(/\s+/g, "\u00A0");
  return <>{compacted}</>;
}

export function PageHero({
  eyebrow,
  title,
  lead,
  leadScript = false,
  imageSrc,
  imageAlt,
  variant = "default",
  titleBreakAfter,
}: PageHeroProps) {
  return (
    <section
      className={cn("page-hero", variant === "team" && "page-hero--team")}
      aria-labelledby="page-hero-title"
    >
      <div className="page-hero__media" aria-hidden="true">
        <MediaImage src={imageSrc} alt="" fill eager quality={78} sizes="100vw" />
      </div>
      <div className="page-hero__veil" aria-hidden="true" />
      <div className="page-hero__content">
        <p className="page-hero__eyebrow">{eyebrow}</p>
        <h1 className="page-hero__title" id="page-hero-title">
          <TitleWithPreferredBreak title={title} breakAfter={titleBreakAfter} />
        </h1>
        {lead ? (
          <p className={cn("page-hero__lead", leadScript && "page-hero__lead--script")}>
            {leadScript ? <ScriptLead text={lead} /> : lead}
          </p>
        ) : null}
      </div>
      <span className="sr-only">{imageAlt}</span>
    </section>
  );
}
