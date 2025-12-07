import { Link } from "react-router-dom";
import Layout from "@/components/Layout";
import { useCart } from "@/lib/cart";
import { Minus, Plus, Trash2, ShoppingBag, ArrowRight } from "lucide-react";

const Cart = () => {
  const { items, removeItem, updateQuantity, getTotalPrice, clearCart } = useCart();

  if (items.length === 0) {
    return (
      <Layout>
        <div className="min-h-[60vh] flex flex-col items-center justify-center text-center px-4">
          <ShoppingBag size={64} className="text-muted-foreground mb-6" />
          <h1 className="font-display text-3xl text-foreground mb-4">Your Cart is Empty</h1>
          <p className="font-body text-muted-foreground mb-8 max-w-md">
            Discover our exclusive collection of fragrances and find your signature scent.
          </p>
          <Link to="/shop" className="luxury-button">
            Start Shopping
          </Link>
        </div>
      </Layout>
    );
  }

  const subtotal = getTotalPrice();
  const shipping = subtotal >= 500 ? 0 : 75;
  const total = subtotal + shipping;

  return (
    <Layout>
      {/* Header */}
      <section className="py-12 bg-card border-b border-gold/10">
        <div className="container mx-auto px-4 lg:px-8 text-center">
          <h1 className="font-display text-4xl md:text-5xl text-foreground">Shopping Cart</h1>
          <p className="font-body text-muted-foreground mt-2">
            {items.length} {items.length === 1 ? "item" : "items"} in your cart
          </p>
        </div>
      </section>

      <section className="py-12">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-3 gap-12">
            {/* Cart Items */}
            <div className="lg:col-span-2 space-y-6">
              {items.map(({ product, quantity }) => (
                <div
                  key={product.id}
                  className="flex gap-6 p-6 bg-card border border-gold/20 group"
                >
                  {/* Image */}
                  <Link to={`/product/${product.id}`} className="flex-shrink-0">
                    <img
                      src={product.image}
                      alt={product.name}
                      className="w-24 h-24 md:w-32 md:h-32 object-cover"
                    />
                  </Link>

                  {/* Details */}
                  <div className="flex-grow">
                    <div className="flex justify-between items-start">
                      <div>
                        <p className="font-sans text-xs uppercase tracking-wider text-muted-foreground">
                          {product.brand}
                        </p>
                        <Link
                          to={`/product/${product.id}`}
                          className="font-display text-xl text-foreground hover:text-primary transition-colors"
                        >
                          {product.name}
                        </Link>
                        <p className="font-body text-sm text-muted-foreground mt-1">
                          {product.size}
                        </p>
                      </div>
                      <button
                        onClick={() => removeItem(product.id)}
                        className="text-muted-foreground hover:text-destructive transition-colors p-2"
                      >
                        <Trash2 size={18} />
                      </button>
                    </div>

                    <div className="flex items-center justify-between mt-4">
                      {/* Quantity */}
                      <div className="flex items-center border border-gold/30">
                        <button
                          onClick={() => updateQuantity(product.id, quantity - 1)}
                          className="px-3 py-2 text-foreground hover:text-primary transition-colors"
                        >
                          <Minus size={14} />
                        </button>
                        <span className="px-4 py-2 font-sans text-sm text-foreground border-x border-gold/30">
                          {quantity}
                        </span>
                        <button
                          onClick={() => updateQuantity(product.id, quantity + 1)}
                          className="px-3 py-2 text-foreground hover:text-primary transition-colors"
                          disabled={quantity >= product.stock}
                        >
                          <Plus size={14} />
                        </button>
                      </div>

                      {/* Price */}
                      <span className="font-display text-xl text-primary">
                        R{product.price * quantity}
                      </span>
                    </div>
                  </div>
                </div>
              ))}

              <button
                onClick={clearCart}
                className="font-sans text-sm text-muted-foreground hover:text-destructive transition-colors"
              >
                Clear Cart
              </button>
            </div>

            {/* Order Summary */}
            <div className="lg:col-span-1">
              <div className="sticky top-24 bg-card border border-gold/20 p-6 space-y-6">
                <h2 className="font-display text-2xl text-foreground">Order Summary</h2>

                <div className="space-y-4 py-4 border-y border-gold/10">
                  <div className="flex justify-between">
                    <span className="font-body text-muted-foreground">Subtotal</span>
                    <span className="font-sans text-foreground">R{subtotal}</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="font-body text-muted-foreground">Shipping</span>
                    <span className="font-sans text-foreground">
                      {shipping === 0 ? "Free" : `R${shipping}`}
                    </span>
                  </div>
                  {shipping > 0 && (
                    <p className="font-body text-xs text-muted-foreground">
                      Free shipping on orders over R500
                    </p>
                  )}
                </div>

                <div className="flex justify-between">
                  <span className="font-display text-xl text-foreground">Total</span>
                  <span className="font-display text-2xl text-primary">R{total}</span>
                </div>

                <Link
                  to="/checkout"
                  className="luxury-button w-full flex items-center justify-center gap-2 group"
                >
                  Proceed to Checkout
                  <ArrowRight size={16} className="group-hover:translate-x-1 transition-transform" />
                </Link>

                <Link
                  to="/shop"
                  className="block text-center font-sans text-sm text-muted-foreground hover:text-primary transition-colors"
                >
                  Continue Shopping
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default Cart;
