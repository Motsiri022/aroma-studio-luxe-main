import { Link } from "react-router-dom";
import Layout from "@/components/Layout";
import { CheckCircle, Package, Mail, ArrowRight } from "lucide-react";

const PaymentSuccess = () => {
  const orderNumber = `AS${Date.now().toString().slice(-8)}`;

  return (
    <Layout>
      <section className="min-h-[70vh] flex items-center justify-center py-20">
        <div className="container mx-auto px-4">
          <div className="max-w-2xl mx-auto text-center">
            {/* Success Icon */}
            <div className="mb-8 animate-scale-in">
              <div className="w-24 h-24 mx-auto rounded-full bg-success/20 flex items-center justify-center">
                <CheckCircle size={48} className="text-success" />
              </div>
            </div>

            {/* Content */}
            <div className="space-y-6 animate-fade-up opacity-0" style={{ animationDelay: "200ms" }}>
              <h1 className="font-display text-4xl md:text-5xl text-foreground">
                Thank You for Your Order
              </h1>
              <p className="font-body text-lg text-muted-foreground">
                Your payment was successful and your order has been confirmed.
              </p>

              <div className="inline-block px-6 py-3 bg-card border border-gold/20">
                <p className="font-sans text-sm text-muted-foreground">Order Number</p>
                <p className="font-display text-2xl text-primary">{orderNumber}</p>
              </div>
            </div>

            {/* Info Cards */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12 animate-fade-up opacity-0" style={{ animationDelay: "400ms" }}>
              <div className="p-6 bg-card border border-gold/20 text-left">
                <Mail className="text-primary mb-4" size={28} />
                <h3 className="font-display text-lg text-foreground mb-2">Confirmation Email</h3>
                <p className="font-body text-sm text-muted-foreground">
                  A confirmation email with your order details has been sent to your inbox.
                </p>
              </div>
              <div className="p-6 bg-card border border-gold/20 text-left">
                <Package className="text-primary mb-4" size={28} />
                <h3 className="font-display text-lg text-foreground mb-2">Shipping Updates</h3>
                <p className="font-body text-sm text-muted-foreground">
                  You'll receive tracking information once your order has been shipped.
                </p>
              </div>
            </div>

            {/* Actions */}
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 mt-12 animate-fade-up opacity-0" style={{ animationDelay: "600ms" }}>
              <Link to="/shop" className="luxury-button inline-flex items-center gap-2 group">
                Continue Shopping
                <ArrowRight size={16} className="group-hover:translate-x-1 transition-transform" />
              </Link>
              <Link to="/" className="luxury-button-outline">
                Back to Home
              </Link>
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default PaymentSuccess;
