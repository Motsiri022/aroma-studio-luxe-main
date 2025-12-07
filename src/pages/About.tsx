import Layout from "@/components/Layout";
import { Link } from "react-router-dom";
import { Award, Heart, Sparkles, Globe } from "lucide-react";

const About = () => {
  return (
    <Layout>
      {/* Hero */}
      <section className="py-20 bg-card border-b border-gold/10 relative overflow-hidden">
        <div className="absolute inset-0 opacity-10">
          <div className="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/30 rounded-full blur-[100px]" />
        </div>
        <div className="container mx-auto px-4 lg:px-8 relative z-10 text-center">
          <p className="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4 animate-fade-up opacity-0" style={{ animationDelay: "100ms" }}>
            Our Story
          </p>
          <h1 className="font-display text-5xl md:text-6xl lg:text-7xl text-foreground mb-6 animate-fade-up opacity-0" style={{ animationDelay: "200ms" }}>
            The <span className="luxury-text">Aroma</span> Studio
          </h1>
          <p className="font-display text-xl italic text-champagne animate-fade-up opacity-0" style={{ animationDelay: "300ms" }}>
            "Not for the masses"
          </p>
        </div>
      </section>

      {/* Mission */}
      <section className="py-20">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="max-w-4xl mx-auto text-center space-y-6">
            <h2 className="font-display text-3xl md:text-4xl text-foreground">
              Curating Exclusivity
            </h2>
            <p className="font-body text-lg text-muted-foreground leading-relaxed">
              The Aroma Studio was born from a passion for the extraordinary. We believe that fragrance is more than just a scent—it's an expression of identity, a statement of sophistication, and a journey through the senses. Our mission is to bring the world's most exceptional fragrances to discerning individuals who appreciate the finer things in life.
            </p>
            <p className="font-body text-lg text-muted-foreground leading-relaxed">
              We carefully curate each fragrance in our collection, selecting only those that meet our exacting standards for quality, uniqueness, and longevity. From the mystique of Arabian oud to the freshness of Mediterranean citrus, every bottle tells a story waiting to be discovered.
            </p>
          </div>
        </div>
      </section>

      {/* Values */}
      <section className="py-20 bg-card border-y border-gold/10">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="text-center mb-12">
            <p className="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
              What Drives Us
            </p>
            <h2 className="font-display text-3xl md:text-4xl text-foreground">
              Our Values
            </h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {[
              {
                icon: Award,
                title: "Authenticity",
                description: "Every fragrance in our collection is 100% authentic, sourced directly from trusted suppliers.",
              },
              {
                icon: Sparkles,
                title: "Excellence",
                description: "We settle for nothing less than exceptional quality in everything we offer.",
              },
              {
                icon: Heart,
                title: "Passion",
                description: "Our love for perfumery drives us to discover and share the world's finest scents.",
              },
              {
                icon: Globe,
                title: "Discovery",
                description: "We travel the globe to find unique fragrances that can't be found elsewhere.",
              },
            ].map((value, index) => (
              <div
                key={index}
                className="text-center p-6 group"
              >
                <div className="w-16 h-16 mx-auto mb-6 rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                  <value.icon size={28} className="text-primary" />
                </div>
                <h3 className="font-display text-xl text-foreground mb-3">{value.title}</h3>
                <p className="font-body text-muted-foreground">{value.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Story */}
      <section className="py-20">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div className="space-y-6">
              <p className="font-sans text-xs uppercase tracking-[0.3em] text-primary">
                The Beginning
              </p>
              <h2 className="font-display text-3xl md:text-4xl text-foreground">
                A Journey of Scents
              </h2>
              <p className="font-body text-lg text-muted-foreground leading-relaxed">
                What started as a personal collection of rare fragrances has evolved into South Africa's premier destination for luxury perfumes. Our founder's obsession with discovering unique scents led to years of exploration through the souks of Dubai, the perfumeries of Paris, and the oud markets of the Middle East.
              </p>
              <p className="font-body text-lg text-muted-foreground leading-relaxed">
                Today, The Aroma Studio brings these treasures directly to you, offering an exclusive selection that you won't find in conventional stores. Each fragrance is chosen not for mass appeal, but for its ability to evoke emotion, create memories, and leave an unforgettable impression.
              </p>
            </div>
            <div className="bg-card border border-gold/20 p-8 space-y-6">
              <div className="border-l-2 border-primary pl-6">
                <p className="font-display text-xl italic text-foreground">
                  "Fragrance is the first impression that lasts forever. We don't sell perfumes—we offer an experience, a journey, a story waiting to unfold on your skin."
                </p>
                <p className="font-sans text-sm text-primary mt-4">— Founder, The Aroma Studio</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="py-20 bg-card border-t border-gold/10">
        <div className="container mx-auto px-4 lg:px-8 text-center">
          <h2 className="font-display text-3xl md:text-4xl text-foreground mb-6">
            Discover Your Signature Scent
          </h2>
          <p className="font-body text-lg text-muted-foreground max-w-2xl mx-auto mb-8">
            Explore our carefully curated collection and find the fragrance that speaks to your soul.
          </p>
          <Link to="/shop" className="luxury-button">
            Explore Collection
          </Link>
        </div>
      </section>
    </Layout>
  );
};

export default About;
