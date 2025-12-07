import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import Layout from "@/components/Layout";
import { useCart } from "@/lib/cart";
import { Lock, CreditCard, Truck, ChevronRight } from "lucide-react";
import { toast } from "@/hooks/use-toast";

const Checkout = () => {
  const navigate = useNavigate();
  const { items, getTotalPrice, clearCart } = useCart();
  const [isProcessing, setIsProcessing] = useState(false);
  const [formData, setFormData] = useState({
    email: "",
    firstName: "",
    lastName: "",
    address: "",
    city: "",
    postalCode: "",
    phone: "",
    cardNumber: "",
    expiryDate: "",
    cvv: "",
  });

  const subtotal = getTotalPrice();
  const shipping = subtotal >= 500 ? 0 : 75;
  const total = subtotal + shipping;

  const handleInputChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value });
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsProcessing(true);

    // Simulate payment processing
    await new Promise((resolve) => setTimeout(resolve, 2000));

    // Simulate success/failure (80% success rate for demo)
    const isSuccess = Math.random() > 0.2;

    if (isSuccess) {
      clearCart();
      navigate("/payment-success");
    } else {
      navigate("/payment-failed");
    }
  };

  if (items.length === 0) {
    return (
      <Layout>
        <div className="min-h-[60vh] flex flex-col items-center justify-center text-center px-4">
          <h1 className="font-display text-3xl text-foreground mb-4">Your cart is empty</h1>
          <Link to="/shop" className="luxury-button">
            Continue Shopping
          </Link>
        </div>
      </Layout>
    );
  }

  return (
    <Layout>
      {/* Header */}
      <section className="py-8 bg-card border-b border-gold/10">
        <div className="container mx-auto px-4 lg:px-8">
          <nav className="flex items-center gap-2 font-sans text-sm text-muted-foreground">
            <Link to="/cart" className="hover:text-primary transition-colors">Cart</Link>
            <ChevronRight size={14} />
            <span className="text-foreground">Checkout</span>
          </nav>
        </div>
      </section>

      <section className="py-12">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="max-w-6xl mx-auto">
            <h1 className="font-display text-4xl text-foreground text-center mb-12">Secure Checkout</h1>

            <form onSubmit={handleSubmit}>
              <div className="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {/* Form */}
                <div className="space-y-8">
                  {/* Contact */}
                  <div className="space-y-4">
                    <h2 className="font-display text-xl text-foreground flex items-center gap-2">
                      Contact Information
                    </h2>
                    <input
                      type="email"
                      name="email"
                      placeholder="Email Address"
                      required
                      value={formData.email}
                      onChange={handleInputChange}
                      className="w-full px-4 py-3 luxury-input"
                    />
                    <input
                      type="tel"
                      name="phone"
                      placeholder="Phone Number"
                      required
                      value={formData.phone}
                      onChange={handleInputChange}
                      className="w-full px-4 py-3 luxury-input"
                    />
                  </div>

                  {/* Shipping */}
                  <div className="space-y-4">
                    <h2 className="font-display text-xl text-foreground flex items-center gap-2">
                      <Truck size={20} className="text-primary" />
                      Shipping Address
                    </h2>
                    <div className="grid grid-cols-2 gap-4">
                      <input
                        type="text"
                        name="firstName"
                        placeholder="First Name"
                        required
                        value={formData.firstName}
                        onChange={handleInputChange}
                        className="px-4 py-3 luxury-input"
                      />
                      <input
                        type="text"
                        name="lastName"
                        placeholder="Last Name"
                        required
                        value={formData.lastName}
                        onChange={handleInputChange}
                        className="px-4 py-3 luxury-input"
                      />
                    </div>
                    <input
                      type="text"
                      name="address"
                      placeholder="Street Address"
                      required
                      value={formData.address}
                      onChange={handleInputChange}
                      className="w-full px-4 py-3 luxury-input"
                    />
                    <div className="grid grid-cols-2 gap-4">
                      <input
                        type="text"
                        name="city"
                        placeholder="City"
                        required
                        value={formData.city}
                        onChange={handleInputChange}
                        className="px-4 py-3 luxury-input"
                      />
                      <input
                        type="text"
                        name="postalCode"
                        placeholder="Postal Code"
                        required
                        value={formData.postalCode}
                        onChange={handleInputChange}
                        className="px-4 py-3 luxury-input"
                      />
                    </div>
                  </div>

                  {/* Payment */}
                  <div className="space-y-4">
                    <h2 className="font-display text-xl text-foreground flex items-center gap-2">
                      <CreditCard size={20} className="text-primary" />
                      Payment Details
                    </h2>
                    <input
                      type="text"
                      name="cardNumber"
                      placeholder="Card Number"
                      required
                      value={formData.cardNumber}
                      onChange={handleInputChange}
                      className="w-full px-4 py-3 luxury-input"
                    />
                    <div className="grid grid-cols-2 gap-4">
                      <input
                        type="text"
                        name="expiryDate"
                        placeholder="MM/YY"
                        required
                        value={formData.expiryDate}
                        onChange={handleInputChange}
                        className="px-4 py-3 luxury-input"
                      />
                      <input
                        type="text"
                        name="cvv"
                        placeholder="CVV"
                        required
                        value={formData.cvv}
                        onChange={handleInputChange}
                        className="px-4 py-3 luxury-input"
                      />
                    </div>
                  </div>

                  {/* Privacy Note */}
                  <div className="flex items-start gap-3 p-4 bg-muted/30 border border-gold/10">
                    <Lock size={18} className="text-primary flex-shrink-0 mt-0.5" />
                    <p className="font-body text-sm text-muted-foreground">
                      Your payment information is encrypted and secure. We never store your card details.
                    </p>
                  </div>
                </div>

                {/* Order Summary */}
                <div>
                  <div className="sticky top-24 bg-card border border-gold/20 p-6 space-y-6">
                    <h2 className="font-display text-2xl text-foreground">Order Summary</h2>

                    {/* Items */}
                    <div className="space-y-4 max-h-64 overflow-y-auto">
                      {items.map(({ product, quantity }) => (
                        <div key={product.id} className="flex gap-4">
                          <img
                            src={product.image}
                            alt={product.name}
                            className="w-16 h-16 object-cover"
                          />
                          <div className="flex-grow">
                            <p className="font-display text-foreground">{product.name}</p>
                            <p className="font-body text-sm text-muted-foreground">
                              Qty: {quantity}
                            </p>
                          </div>
                          <span className="font-sans text-foreground">
                            R{product.price * quantity}
                          </span>
                        </div>
                      ))}
                    </div>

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
                    </div>

                    <div className="flex justify-between">
                      <span className="font-display text-xl text-foreground">Total</span>
                      <span className="font-display text-2xl text-primary">R{total}</span>
                    </div>

                    <button
                      type="submit"
                      disabled={isProcessing}
                      className="luxury-button w-full flex items-center justify-center gap-2 disabled:opacity-50"
                    >
                      {isProcessing ? (
                        <>
                          <div className="w-5 h-5 border-2 border-primary-foreground/30 border-t-primary-foreground rounded-full animate-spin" />
                          Processing...
                        </>
                      ) : (
                        <>
                          <Lock size={16} />
                          Complete Order
                        </>
                      )}
                    </button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default Checkout;
