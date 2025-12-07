import { Link } from "react-router-dom";
import Layout from "@/components/Layout";
import ProductCard from "@/components/ProductCard";
import { getFeaturedProducts, getNewProducts } from "@/lib/products";
import { ArrowRight, Sparkles, Shield, Truck } from "lucide-react";

const Index = () => {
  const featuredProducts = getFeaturedProducts();
  const newProducts = getNewProducts();

  return (
    <Layout>
      {/* Hero Section */}
      <section className="relative min-h-[90vh] flex items-center justify-center overflow-hidden">
        {/* Background gradient */}
        <div className="absolute inset-0 bg-gradient-to-b from-noir via-charcoal to-noir" />
        
        {/* Gold accent overlay */}
        <div className="absolute inset-0 opacity-20">
          <div className="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/30 rounded-full blur-[100px]" />
          <div className="absolute bottom-1/4 right-1/4 w-64 h-64 bg-amber/20 rounded-full blur-[80px]" />
        </div>

        {/* Decorative lines */}
        <div className="absolute inset-0 pointer-events-none">
          <div className="absolute top-0 left-1/2 w-px h-32 bg-gradient-to-b from-transparent via-gold/30 to-transparent" />
          <div className="absolute bottom-0 left-1/2 w-px h-32 bg-gradient-to-t from-transparent via-gold/30 to-transparent" />
        </div>

        <div className="container mx-auto px-4 lg:px-8 relative z-10 text-center">
          <div className="max-w-4xl mx-auto space-y-8">
            <p className="font-sans text-xs uppercase tracking-[0.4em] text-primary animate-fade-up opacity-0" style={{ animationDelay: "200ms" }}>
              Exclusive Fragrances
            </p>
            
            <h1 className="font-display text-5xl md:text-7xl lg:text-8xl text-foreground animate-fade-up opacity-0" style={{ animationDelay: "400ms" }}>
              The Aroma
              <span className="block luxury-text">Studio</span>
            </h1>
            
            <p className="font-display text-2xl md:text-3xl italic text-champagne animate-fade-up opacity-0" style={{ animationDelay: "600ms" }}>
              "Not for the masses"
            </p>
            
            <p className="font-body text-lg text-muted-foreground max-w-2xl mx-auto animate-fade-up opacity-0" style={{ animationDelay: "800ms" }}>
              Discover an exclusive collection of the world's most sought-after fragrances, 
              curated for those who appreciate the art of perfumery.
            </p>

            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-up opacity-0" style={{ animationDelay: "1000ms" }}>
              <Link
                to="/shop"
                className="luxury-button inline-flex items-center gap-2 group"
              >
                Explore Collection
                <ArrowRight size={16} className="group-hover:translate-x-1 transition-transform" />
              </Link>
              <Link
                to="/about"
                className="luxury-button-outline"
              >
                Our Story
              </Link>
            </div>
          </div>
        </div>

        {/* Scroll indicator */}
        <div className="absolute bottom-8 left-1/2 -translate-x-1/2 animate-float">
          <div className="w-6 h-10 border border-gold/30 rounded-full flex items-start justify-center p-2">
            <div className="w-1 h-2 bg-primary rounded-full animate-pulse" />
          </div>
        </div>
      </section>

      {/* Features Bar */}
      <section className="py-12 bg-card border-y border-gold/10">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            {[
              { icon: Sparkles, title: "Authentic Fragrances", desc: "100% genuine products" },
              { icon: Truck, title: "Swift Delivery", desc: "Nationwide shipping" },
              { icon: Shield, title: "Secure Shopping", desc: "Privacy guaranteed" },
            ].map((feature, index) => (
              <div key={index} className="flex items-center gap-4 justify-center">
                <feature.icon className="text-primary" size={28} />
                <div>
                  <h3 className="font-display text-foreground">{feature.title}</h3>
                  <p className="font-body text-sm text-muted-foreground">{feature.desc}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Featured Products */}
      <section className="py-20">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="text-center mb-12">
            <p className="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
              Curated Selection
            </p>
            <h2 className="font-display text-4xl md:text-5xl text-foreground">
              Featured Fragrances
            </h2>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {featuredProducts.map((product) => (
              <ProductCard key={product.id} product={product} />
            ))}
          </div>

          <div className="text-center mt-12">
            <Link to="/shop" className="luxury-button-outline inline-flex items-center gap-2 group">
              View All Products
              <ArrowRight size={16} className="group-hover:translate-x-1 transition-transform" />
            </Link>
          </div>
        </div>
      </section>

      {/* New Arrivals */}
      {newProducts.length > 0 && (
        <section className="py-20 bg-card">
          <div className="container mx-auto px-4 lg:px-8">
            <div className="text-center mb-12">
              <p className="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
                Just Arrived
              </p>
              <h2 className="font-display text-4xl md:text-5xl text-foreground">
                New Arrivals
              </h2>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
              {newProducts.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>
      )}

      {/* CTA Section */}
      <section className="py-20 relative overflow-hidden">
        <div className="absolute inset-0">
          <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/10 rounded-full blur-[120px]" />
        </div>
        
        <div className="container mx-auto px-4 lg:px-8 relative z-10">
          <div className="max-w-3xl mx-auto text-center space-y-6">
            <h2 className="font-display text-4xl md:text-5xl text-foreground">
              Join the <span className="luxury-text">Exclusive</span> Circle
            </h2>
            <p className="font-body text-lg text-muted-foreground">
              Subscribe to receive early access to new arrivals, exclusive offers, 
              and fragrance guides curated by our experts.
            </p>
            <div className="flex flex-col sm:flex-row items-center gap-4 max-w-md mx-auto">
              <input
                type="email"
                placeholder="Enter your email"
                className="w-full px-6 py-4 luxury-input rounded-sm"
              />
              <button className="luxury-button whitespace-nowrap w-full sm:w-auto">
                Subscribe
              </button>
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default Index;
