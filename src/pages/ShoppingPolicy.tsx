import Layout from "@/components/Layout";
import { Link } from "react-router-dom";
import { ChevronRight, Truck, Clock, MapPin, Shield } from "lucide-react";

const ShoppingPolicy = () => {
  return (
    <Layout>
      {/* Breadcrumb */}
      <div className="border-b border-gold/10 py-4">
        <div className="container mx-auto px-4 lg:px-8">
          <nav className="flex items-center gap-2 font-sans text-sm text-muted-foreground">
            <Link to="/" className="hover:text-primary transition-colors">Home</Link>
            <ChevronRight size={14} />
            <span className="text-foreground">Shipping Policy</span>
          </nav>
        </div>
      </div>

      <section className="py-20">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h1 className="font-display text-4xl md:text-5xl text-foreground mb-8">Shipping Policy</h1>
            <p className="font-body text-muted-foreground mb-8">Last updated: December 2024</p>

            {/* Shipping Overview Cards */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
              {[
                { icon: Truck, title: "Free Shipping", desc: "On orders over R500" },
                { icon: Clock, title: "3-5 Business Days", desc: "Standard delivery time" },
                { icon: MapPin, title: "Nationwide", desc: "We ship across South Africa" },
                { icon: Shield, title: "Insured Shipping", desc: "All packages are protected" },
              ].map((item, index) => (
                <div key={index} className="bg-card border border-gold/20 p-6 flex items-center gap-4">
                  <div className="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                    <item.icon size={24} className="text-primary" />
                  </div>
                  <div>
                    <h3 className="font-display text-lg text-foreground">{item.title}</h3>
                    <p className="font-body text-sm text-muted-foreground">{item.desc}</p>
                  </div>
                </div>
              ))}
            </div>

            <div className="space-y-8 font-body text-muted-foreground leading-relaxed">
              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">1. Shipping Rates</h2>
                <div className="overflow-x-auto">
                  <table className="w-full border border-gold/20">
                    <thead>
                      <tr className="bg-card">
                        <th className="text-left p-4 font-display text-foreground border-b border-gold/20">Order Value</th>
                        <th className="text-left p-4 font-display text-foreground border-b border-gold/20">Shipping Cost</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr className="border-b border-gold/10">
                        <td className="p-4">Under R500</td>
                        <td className="p-4">R75</td>
                      </tr>
                      <tr>
                        <td className="p-4">R500 and above</td>
                        <td className="p-4 text-success">FREE</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">2. Delivery Times</h2>
                <p className="mb-4">
                  Orders are typically processed within 1-2 business days. Once shipped, delivery times are as follows:
                </p>
                <ul className="list-disc list-inside space-y-2 ml-4">
                  <li><strong>Gauteng:</strong> 2-3 business days</li>
                  <li><strong>Western Cape, KwaZulu-Natal:</strong> 3-4 business days</li>
                  <li><strong>Other provinces:</strong> 4-5 business days</li>
                </ul>
                <p className="mt-4 text-sm">
                  Please note that delivery times may be extended during peak seasons and public holidays.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">3. Order Tracking</h2>
                <p>
                  Once your order has been shipped, you will receive a confirmation email with your tracking number. You can track your package using the courier's website or by logging into your account on our website.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">4. Delivery Address</h2>
                <p>
                  Please ensure your delivery address is complete and accurate. We are not responsible for delays or failed deliveries due to incorrect address information. If you need to change your delivery address after placing an order, please contact us immediately.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">5. Failed Delivery Attempts</h2>
                <p>
                  Our courier partner will make up to 3 delivery attempts. If delivery is unsuccessful after these attempts, your package will be returned to us. In such cases, a redelivery fee may apply.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">6. Packaging</h2>
                <p>
                  All fragrances are carefully packaged in protective materials to ensure they arrive in perfect condition. Our packaging is discreet with no indication of the contents on the exterior.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">7. International Shipping</h2>
                <p>
                  Currently, we only ship within South Africa. We are working on expanding our shipping options to include international destinations in the future. Please check back for updates.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">8. Contact Us</h2>
                <p>
                  If you have any questions about shipping or need assistance with your order, please contact us:
                </p>
                <p className="mt-4">
                  <span className="text-primary">Email:</span> shipping@thearomastudio.co.za<br />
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

export default ShoppingPolicy;
