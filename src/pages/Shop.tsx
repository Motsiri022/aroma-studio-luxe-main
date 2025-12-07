import { useState, useMemo } from "react";
import Layout from "@/components/Layout";
import ProductCard from "@/components/ProductCard";
import { products, getProductsByCategory } from "@/lib/products";
import { Filter, Grid, LayoutGrid, SlidersHorizontal } from "lucide-react";

const Shop = () => {
  const [category, setCategory] = useState("all");
  const [sortBy, setSortBy] = useState("default");
  const [priceRange, setPriceRange] = useState<[number, number]>([0, 500]);
  const [showFilters, setShowFilters] = useState(false);

  const categories = [
    { id: "all", name: "All Fragrances" },
    { id: "men", name: "For Him" },
    { id: "women", name: "For Her" },
    { id: "unisex", name: "Unisex" },
  ];

  const filteredProducts = useMemo(() => {
    let result = getProductsByCategory(category);
    
    // Price filter
    result = result.filter(
      (p) => p.price >= priceRange[0] && p.price <= priceRange[1]
    );

    // Sort
    switch (sortBy) {
      case "price-low":
        result = [...result].sort((a, b) => a.price - b.price);
        break;
      case "price-high":
        result = [...result].sort((a, b) => b.price - a.price);
        break;
      case "name":
        result = [...result].sort((a, b) => a.name.localeCompare(b.name));
        break;
      case "new":
        result = [...result].sort((a, b) => (b.new ? 1 : 0) - (a.new ? 1 : 0));
        break;
      default:
        break;
    }

    return result;
  }, [category, sortBy, priceRange]);

  return (
    <Layout>
      {/* Hero */}
      <section className="py-20 bg-card border-b border-gold/10">
        <div className="container mx-auto px-4 lg:px-8 text-center">
          <p className="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
            The Collection
          </p>
          <h1 className="font-display text-5xl md:text-6xl text-foreground mb-6">
            Shop Fragrances
          </h1>
          <p className="font-body text-lg text-muted-foreground max-w-2xl mx-auto">
            Explore our curated selection of the finest fragrances from around the world.
            Each scent tells a unique story.
          </p>
        </div>
      </section>

      <section className="py-12">
        <div className="container mx-auto px-4 lg:px-8">
          {/* Filter Bar */}
          <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 mb-10 pb-6 border-b border-gold/10">
            {/* Categories */}
            <div className="flex flex-wrap gap-2">
              {categories.map((cat) => (
                <button
                  key={cat.id}
                  onClick={() => setCategory(cat.id)}
                  className={`px-5 py-2 font-sans text-sm uppercase tracking-wider transition-all duration-300 ${
                    category === cat.id
                      ? "bg-primary text-primary-foreground"
                      : "border border-gold/20 text-foreground hover:border-gold/50"
                  }`}
                >
                  {cat.name}
                </button>
              ))}
            </div>

            <div className="flex items-center gap-4">
              {/* Sort */}
              <select
                value={sortBy}
                onChange={(e) => setSortBy(e.target.value)}
                className="px-4 py-2 bg-input border border-gold/20 text-foreground font-sans text-sm focus:border-gold/50 focus:outline-none"
              >
                <option value="default">Sort by</option>
                <option value="price-low">Price: Low to High</option>
                <option value="price-high">Price: High to Low</option>
                <option value="name">Name: A-Z</option>
                <option value="new">New Arrivals</option>
              </select>

              {/* Filter Toggle */}
              <button
                onClick={() => setShowFilters(!showFilters)}
                className="flex items-center gap-2 px-4 py-2 border border-gold/20 text-foreground hover:border-gold/50 transition-colors"
              >
                <SlidersHorizontal size={18} />
                <span className="font-sans text-sm">Filters</span>
              </button>
            </div>
          </div>

          {/* Filters Panel */}
          {showFilters && (
            <div className="mb-10 p-6 bg-card border border-gold/20 animate-fade-in">
              <h3 className="font-display text-lg text-foreground mb-4">Price Range</h3>
              <div className="flex items-center gap-4">
                <input
                  type="range"
                  min="0"
                  max="500"
                  value={priceRange[1]}
                  onChange={(e) => setPriceRange([priceRange[0], parseInt(e.target.value)])}
                  className="w-full accent-primary"
                />
                <span className="font-sans text-sm text-muted-foreground whitespace-nowrap">
                  R{priceRange[0]} - R{priceRange[1]}
                </span>
              </div>
            </div>
          )}

          {/* Results Count */}
          <p className="font-body text-muted-foreground mb-8">
            Showing {filteredProducts.length} {filteredProducts.length === 1 ? "fragrance" : "fragrances"}
          </p>

          {/* Products Grid */}
          {filteredProducts.length > 0 ? (
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
              {filteredProducts.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          ) : (
            <div className="text-center py-20">
              <p className="font-display text-2xl text-foreground mb-4">No fragrances found</p>
              <p className="font-body text-muted-foreground">
                Try adjusting your filters to find what you're looking for.
              </p>
            </div>
          )}
        </div>
      </section>
    </Layout>
  );
};

export default Shop;
