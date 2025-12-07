import { Link } from "react-router-dom";
import { Product } from "@/lib/products";
import { useCart } from "@/lib/cart";
import { ShoppingBag, Heart } from "lucide-react";
import { useState } from "react";
import { toast } from "@/hooks/use-toast";

interface ProductCardProps {
  product: Product;
}

const ProductCard = ({ product }: ProductCardProps) => {
  const [isHovered, setIsHovered] = useState(false);
  const [isLiked, setIsLiked] = useState(false);
  const addItem = useCart((state) => state.addItem);

  const handleAddToCart = (e: React.MouseEvent) => {
    e.preventDefault();
    if (product.stock > 0) {
      addItem(product);
      toast({
        title: "Added to cart",
        description: `${product.name} has been added to your cart.`,
      });
    }
  };

  const getStockStatus = () => {
    if (product.stock === 0) return { text: "Out of Stock", color: "text-destructive" };
    if (product.stock <= 3) return { text: `Only ${product.stock} left`, color: "text-amber" };
    if (product.stock <= 5) return { text: "Low Stock", color: "text-amber" };
    return { text: "In Stock", color: "text-success" };
  };

  const stockStatus = getStockStatus();

  return (
    <Link
      to={`/product/${product.id}`}
      className="group block"
      onMouseEnter={() => setIsHovered(true)}
      onMouseLeave={() => setIsHovered(false)}
    >
      <div className="luxury-card overflow-hidden">
        {/* Image Container */}
        <div className="relative aspect-[3/4] overflow-hidden bg-charcoal">
          <img
            src={product.image}
            alt={product.name}
            className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
          />
          
          {/* Overlay */}
          <div className={`absolute inset-0 bg-noir/60 transition-opacity duration-500 ${isHovered ? "opacity-100" : "opacity-0"}`}>
            <div className="absolute inset-0 flex items-center justify-center gap-4">
              <button
                onClick={handleAddToCart}
                disabled={product.stock === 0}
                className="w-12 h-12 rounded-full bg-primary text-primary-foreground flex items-center justify-center transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 hover:bg-gold-light disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <ShoppingBag size={20} />
              </button>
              <button
                onClick={(e) => {
                  e.preventDefault();
                  setIsLiked(!isLiked);
                }}
                className="w-12 h-12 rounded-full border border-foreground/30 text-foreground flex items-center justify-center transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 delay-75 hover:border-primary hover:text-primary"
              >
                <Heart size={20} fill={isLiked ? "currentColor" : "none"} />
              </button>
            </div>
          </div>

          {/* Badges */}
          <div className="absolute top-4 left-4 flex flex-col gap-2">
            {product.new && (
              <span className="px-3 py-1 bg-primary text-primary-foreground text-xs font-sans uppercase tracking-wider">
                New
              </span>
            )}
            {product.originalPrice && (
              <span className="px-3 py-1 bg-destructive text-destructive-foreground text-xs font-sans uppercase tracking-wider">
                Sale
              </span>
            )}
          </div>
        </div>

        {/* Content */}
        <div className="p-5 space-y-3">
          <div className="flex items-start justify-between gap-2">
            <div>
              <p className="font-sans text-xs uppercase tracking-wider text-muted-foreground">
                {product.brand}
              </p>
              <h3 className="font-display text-lg text-foreground group-hover:text-primary transition-colors">
                {product.name}
              </h3>
            </div>
            <span className={`font-sans text-xs ${stockStatus.color}`}>
              {stockStatus.text}
            </span>
          </div>

          <p className="font-body text-sm text-muted-foreground line-clamp-2">
            {product.description}
          </p>

          <div className="flex items-center gap-3">
            <span className="font-display text-xl text-primary">
              R{product.price}
            </span>
            {product.originalPrice && (
              <span className="font-body text-sm text-muted-foreground line-through">
                R{product.originalPrice}
              </span>
            )}
          </div>
        </div>
      </div>
    </Link>
  );
};

export default ProductCard;
