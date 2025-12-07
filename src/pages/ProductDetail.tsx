import { useParams, Link } from "react-router-dom";
import Layout from "@/components/Layout";
import { getProductById, getFeaturedProducts } from "@/lib/products";
import { useCart } from "@/lib/cart";
import { useState } from "react";
import { Minus, Plus, ShoppingBag, Heart, ChevronRight, Truck, Shield, RotateCcw } from "lucide-react";
import { toast } from "@/hooks/use-toast";
import ProductCard from "@/components/ProductCard";

const ProductDetail = () => {
  const { id } = useParams();
  const product = getProductById(id || "");
  const [quantity, setQuantity] = useState(1);
  const [isLiked, setIsLiked] = useState(false);
  const addItem = useCart((state) => state.addItem);

  if (!product) {
    return (
      <Layout>
        <div className="min-h-[60vh] flex flex-col items-center justify-center">
          <h1 className="font-display text-3xl text-foreground mb-4">Product Not Found</h1>
          <Link to="/shop" className="luxury-button">
            Return to Shop
          </Link>
        </div>
      </Layout>
    );
  }

  const handleAddToCart = () => {
    for (let i = 0; i < quantity; i++) {
      addItem(product);
    }
    toast({
      title: "Added to cart",
      description: `${quantity}x ${product.name} has been added to your cart.`,
    });
  };

  const getStockStatus = () => {
    if (product.stock === 0) return { text: "Out of Stock", color: "text-destructive", bg: "bg-destructive/10" };
    if (product.stock <= 3) return { text: `Only ${product.stock} left`, color: "text-amber", bg: "bg-amber/10" };
    if (product.stock <= 5) return { text: "Low Stock", color: "text-amber", bg: "bg-amber/10" };
    return { text: "In Stock", color: "text-success", bg: "bg-success/10" };
  };

  const stockStatus = getStockStatus();
  const relatedProducts = getFeaturedProducts().filter((p) => p.id !== product.id).slice(0, 4);

  return (
    <Layout>
      {/* Breadcrumb */}
      <div className="border-b border-gold/10 py-4">
        <div className="container mx-auto px-4 lg:px-8">
          <nav className="flex items-center gap-2 font-sans text-sm text-muted-foreground">
            <Link to="/" className="hover:text-primary transition-colors">Home</Link>
            <ChevronRight size={14} />
            <Link to="/shop" className="hover:text-primary transition-colors">Shop</Link>
            <ChevronRight size={14} />
            <span className="text-foreground">{product.name}</span>
          </nav>
        </div>
      </div>

      {/* Product Section */}
      <section className="py-12">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12">
            {/* Image */}
            <div className="relative">
              <div className="aspect-square overflow-hidden bg-charcoal border border-gold/20">
                <img
                  src={product.image}
                  alt={product.name}
                  className="w-full h-full object-cover"
                />
              </div>
              {/* Badges */}
              <div className="absolute top-4 left-4 flex flex-col gap-2">
                {product.new && (
                  <span className="px-4 py-1 bg-primary text-primary-foreground text-xs font-sans uppercase tracking-wider">
                    New
                  </span>
                )}
                {product.originalPrice && (
                  <span className="px-4 py-1 bg-destructive text-destructive-foreground text-xs font-sans uppercase tracking-wider">
                    Sale
                  </span>
                )}
              </div>
            </div>

            {/* Details */}
            <div className="space-y-6">
              <div>
                <p className="font-sans text-xs uppercase tracking-[0.2em] text-primary mb-2">
                  {product.brand}
                </p>
                <h1 className="font-display text-4xl md:text-5xl text-foreground mb-4">
                  {product.name}
                </h1>
                <div className="flex items-center gap-4 mb-4">
                  <span className="font-display text-3xl text-primary">R{product.price}</span>
                  {product.originalPrice && (
                    <span className="font-body text-xl text-muted-foreground line-through">
                      R{product.originalPrice}
                    </span>
                  )}
                </div>
                <span className={`inline-block px-3 py-1 ${stockStatus.bg} ${stockStatus.color} font-sans text-sm`}>
                  {stockStatus.text}
                </span>
              </div>

              <p className="font-body text-lg text-muted-foreground leading-relaxed">
                {product.longDescription}
              </p>

              {/* Fragrance Notes */}
              <div className="space-y-4 py-6 border-y border-gold/10">
                <h3 className="font-display text-lg text-foreground">Fragrance Notes</h3>
                <div className="grid grid-cols-3 gap-4">
                  <div>
                    <p className="font-sans text-xs uppercase tracking-wider text-primary mb-2">Top</p>
                    <p className="font-body text-sm text-muted-foreground">
                      {product.notes.top.join(", ")}
                    </p>
                  </div>
                  <div>
                    <p className="font-sans text-xs uppercase tracking-wider text-primary mb-2">Heart</p>
                    <p className="font-body text-sm text-muted-foreground">
                      {product.notes.middle.join(", ")}
                    </p>
                  </div>
                  <div>
                    <p className="font-sans text-xs uppercase tracking-wider text-primary mb-2">Base</p>
                    <p className="font-body text-sm text-muted-foreground">
                      {product.notes.base.join(", ")}
                    </p>
                  </div>
                </div>
              </div>

              {/* Size */}
              <div>
                <p className="font-sans text-xs uppercase tracking-wider text-muted-foreground mb-2">Size</p>
                <span className="inline-block px-4 py-2 border border-gold/30 text-foreground font-sans text-sm">
                  {product.size}
                </span>
              </div>

              {/* Quantity & Add to Cart */}
              <div className="flex flex-col sm:flex-row gap-4">
                <div className="flex items-center border border-gold/30">
                  <button
                    onClick={() => setQuantity(Math.max(1, quantity - 1))}
                    className="px-4 py-3 text-foreground hover:text-primary transition-colors"
                    disabled={product.stock === 0}
                  >
                    <Minus size={18} />
                  </button>
                  <span className="px-6 py-3 font-sans text-foreground border-x border-gold/30">
                    {quantity}
                  </span>
                  <button
                    onClick={() => setQuantity(Math.min(product.stock, quantity + 1))}
                    className="px-4 py-3 text-foreground hover:text-primary transition-colors"
                    disabled={product.stock === 0}
                  >
                    <Plus size={18} />
                  </button>
                </div>
                
                <button
                  onClick={handleAddToCart}
                  disabled={product.stock === 0}
                  className="flex-grow luxury-button flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  <ShoppingBag size={18} />
                  Add to Cart
                </button>

                <button
                  onClick={() => setIsLiked(!isLiked)}
                  className="px-4 py-3 border border-gold/30 text-foreground hover:text-primary hover:border-gold/50 transition-colors"
                >
                  <Heart size={18} fill={isLiked ? "currentColor" : "none"} />
                </button>
              </div>

              {/* Features */}
              <div className="grid grid-cols-3 gap-4 pt-6">
                {[
                  { icon: Truck, text: "Free Shipping" },
                  { icon: Shield, text: "Authentic" },
                  { icon: RotateCcw, text: "Easy Returns" },
                ].map((feature, index) => (
                  <div key={index} className="text-center">
                    <feature.icon className="mx-auto text-primary mb-2" size={24} />
                    <p className="font-sans text-xs text-muted-foreground">{feature.text}</p>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* Related Products */}
      {relatedProducts.length > 0 && (
        <section className="py-16 bg-card border-t border-gold/10">
          <div className="container mx-auto px-4 lg:px-8">
            <h2 className="font-display text-3xl text-foreground text-center mb-10">
              You May Also Like
            </h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
              {relatedProducts.map((product) => (
                <ProductCard key={product.id} product={product} />
              ))}
            </div>
          </div>
        </section>
      )}
    </Layout>
  );
};

export default ProductDetail;
