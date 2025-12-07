import { Link } from "react-router-dom";
import Layout from "@/components/Layout";
import { XCircle, RefreshCw, MessageCircle, ArrowRight } from "lucide-react";

const PaymentFailed = () => {
  return (
    <Layout>
      <section className="min-h-[70vh] flex items-center justify-center py-20">
        <div className="container mx-auto px-4">
          <div className="max-w-2xl mx-auto text-center">
            {/* Error Icon */}
            <div className="mb-8 animate-scale-in">
              <div className="w-24 h-24 mx-auto rounded-full bg-destructive/20 flex items-center justify-center">
                <XCircle size={48} className="text-destructive" />
              </div>
            </div>

            {/* Content */}
            <div className="space-y-6 animate-fade-up opacity-0" style={{ animationDelay: "200ms" }}>
              <h1 className="font-display text-4xl md:text-5xl text-foreground">
                Payment Unsuccessful
              </h1>
              <p className="font-body text-lg text-muted-foreground max-w-md mx-auto">
                We couldn't process your payment. Don't worry, no charges were made to your account.
              </p>
            </div>

            {/* Possible Reasons */}
            <div className="mt-12 p-6 bg-card border border-gold/20 text-left animate-fade-up opacity-0" style={{ animationDelay: "400ms" }}>
              <h3 className="font-display text-lg text-foreground mb-4">This could have happened because:</h3>
              <ul className="space-y-3 font-body text-muted-foreground">
                <li className="flex items-start gap-3">
                  <span className="text-primary">•</span>
                  Insufficient funds in your account
                </li>
                <li className="flex items-start gap-3">
                  <span className="text-primary">•</span>
                  Card details were entered incorrectly
                </li>
                <li className="flex items-start gap-3">
                  <span className="text-primary">•</span>
                  Your bank declined the transaction
                </li>
                <li className="flex items-start gap-3">
                  <span className="text-primary">•</span>
                  Network or connection issues
                </li>
              </ul>
            </div>

            {/* Actions */}
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4 mt-12 animate-fade-up opacity-0" style={{ animationDelay: "600ms" }}>
              <Link to="/checkout" className="luxury-button inline-flex items-center gap-2 group">
                <RefreshCw size={16} />
                Try Again
              </Link>
              <Link to="/contact" className="luxury-button-outline inline-flex items-center gap-2">
                <MessageCircle size={16} />
                Contact Support
              </Link>
            </div>

            <p className="mt-8 font-body text-sm text-muted-foreground animate-fade-up opacity-0" style={{ animationDelay: "800ms" }}>
              Your cart items have been saved. You can return to checkout at any time.
            </p>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default PaymentFailed;
