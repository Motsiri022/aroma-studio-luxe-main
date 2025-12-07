import Layout from "@/components/Layout";
import { Link } from "react-router-dom";
import { ChevronRight, AlertCircle } from "lucide-react";

const RefundPolicy = () => {
  return (
    <Layout>
      {/* Breadcrumb */}
      <div className="border-b border-gold/10 py-4">
        <div className="container mx-auto px-4 lg:px-8">
          <nav className="flex items-center gap-2 font-sans text-sm text-muted-foreground">
            <Link to="/" className="hover:text-primary transition-colors">Home</Link>
            <ChevronRight size={14} />
            <span className="text-foreground">Refund Policy</span>
          </nav>
        </div>
      </div>

      <section className="py-20">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h1 className="font-display text-4xl md:text-5xl text-foreground mb-8">Refund Policy</h1>
            <p className="font-body text-muted-foreground mb-8">Last updated: December 2024</p>

            {/* Important Notice */}
            <div className="bg-primary/10 border border-primary/30 p-6 mb-10 flex items-start gap-4">
              <AlertCircle className="text-primary flex-shrink-0 mt-1" size={24} />
              <div>
                <h3 className="font-display text-lg text-foreground mb-2">Important Notice</h3>
                <p className="font-body text-muted-foreground">
                  Due to the nature of fragrance products and hygiene regulations, we can only accept returns of unopened, sealed products. Please read our policy carefully before making a purchase.
                </p>
              </div>
            </div>

            <div className="space-y-8 font-body text-muted-foreground leading-relaxed">
              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">1. Return Eligibility</h2>
                <p className="mb-4">To be eligible for a return, your item must be:</p>
                <ul className="list-disc list-inside space-y-2 ml-4">
                  <li>Unused and in the same condition that you received it</li>
                  <li>In the original packaging with all seals intact</li>
                  <li>Returned within 14 days of delivery</li>
                  <li>Accompanied by the original receipt or proof of purchase</li>
                </ul>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">2. Non-Returnable Items</h2>
                <p className="mb-4">The following items cannot be returned:</p>
                <ul className="list-disc list-inside space-y-2 ml-4">
                  <li>Opened or used fragrances</li>
                  <li>Products with broken seals</li>
                  <li>Gift cards</li>
                  <li>Items purchased during clearance sales (unless defective)</li>
                </ul>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">3. How to Request a Return</h2>
                <p className="mb-4">To initiate a return:</p>
                <ol className="list-decimal list-inside space-y-2 ml-4">
                  <li>Contact us at returns@thearomastudio.co.za within 14 days of receiving your order</li>
                  <li>Provide your order number and reason for the return</li>
                  <li>Wait for our team to approve your return request</li>
                  <li>Ship the item back to us using a tracked shipping method</li>
                </ol>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">4. Refund Process</h2>
                <p className="mb-4">
                  Once we receive your return and verify its condition, we will process your refund within 5-7 business days. The refund will be credited to your original payment method.
                </p>
                <p>
                  Please note that shipping costs are non-refundable. If you received free shipping on your original order, the standard shipping cost will be deducted from your refund.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">5. Damaged or Defective Items</h2>
                <p>
                  If you receive a damaged or defective item, please contact us immediately at support@thearomastudio.co.za with photos of the damage. We will arrange for a replacement or full refund at no additional cost to you.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">6. Exchanges</h2>
                <p>
                  We do not offer direct exchanges. If you wish to exchange an item, please return the original item for a refund and place a new order for the desired product.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">7. Contact Us</h2>
                <p>
                  If you have any questions about our refund policy, please contact us:
                </p>
                <p className="mt-4">
                  <span className="text-primary">Email:</span> returns@thearomastudio.co.za<br />
                  <span className="text-primary">Phone:</span> +27 82 956 6758
                </p>
              </section>
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default RefundPolicy;
