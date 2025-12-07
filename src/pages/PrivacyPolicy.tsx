import Layout from "@/components/Layout";
import { Link } from "react-router-dom";
import { ChevronRight } from "lucide-react";

const PrivacyPolicy = () => {
  return (
    <Layout>
      {/* Breadcrumb */}
      <div className="border-b border-gold/10 py-4">
        <div className="container mx-auto px-4 lg:px-8">
          <nav className="flex items-center gap-2 font-sans text-sm text-muted-foreground">
            <Link to="/" className="hover:text-primary transition-colors">Home</Link>
            <ChevronRight size={14} />
            <span className="text-foreground">Privacy Policy</span>
          </nav>
        </div>
      </div>

      <section className="py-20">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="max-w-4xl mx-auto">
            <h1 className="font-display text-4xl md:text-5xl text-foreground mb-8">Privacy Policy</h1>
            <p className="font-body text-muted-foreground mb-8">Last updated: December 2024</p>

            <div className="space-y-8 font-body text-muted-foreground leading-relaxed">
              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">1. Introduction</h2>
                <p>
                  The Aroma Studio ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website and make purchases from us.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">2. Information We Collect</h2>
                <p className="mb-4">We collect information you provide directly to us, including:</p>
                <ul className="list-disc list-inside space-y-2 ml-4">
                  <li>Name, email address, and phone number</li>
                  <li>Billing and shipping addresses</li>
                  <li>Payment information (processed securely through third-party providers)</li>
                  <li>Order history and preferences</li>
                  <li>Communications with our customer service team</li>
                </ul>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">3. How We Use Your Information</h2>
                <p className="mb-4">We use the information we collect to:</p>
                <ul className="list-disc list-inside space-y-2 ml-4">
                  <li>Process and fulfill your orders</li>
                  <li>Send order confirmations and shipping updates</li>
                  <li>Respond to your inquiries and provide customer support</li>
                  <li>Send promotional communications (with your consent)</li>
                  <li>Improve our website and services</li>
                  <li>Prevent fraud and ensure security</li>
                </ul>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">4. Information Sharing</h2>
                <p>
                  We do not sell, trade, or otherwise transfer your personal information to third parties except as necessary to provide our services (such as shipping carriers and payment processors), comply with legal requirements, or protect our rights.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">5. Data Security</h2>
                <p>
                  We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. Your payment information is encrypted using SSL technology and processed through secure third-party payment providers.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">6. Your Rights</h2>
                <p className="mb-4">You have the right to:</p>
                <ul className="list-disc list-inside space-y-2 ml-4">
                  <li>Access and receive a copy of your personal data</li>
                  <li>Rectify any inaccurate personal data</li>
                  <li>Request deletion of your personal data</li>
                  <li>Opt-out of marketing communications</li>
                </ul>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">7. Cookies</h2>
                <p>
                  We use cookies and similar technologies to enhance your browsing experience, analyze website traffic, and personalize content. You can control cookie preferences through your browser settings.
                </p>
              </section>

              <section>
                <h2 className="font-display text-2xl text-foreground mb-4">8. Contact Us</h2>
                <p>
                  If you have questions about this Privacy Policy or wish to exercise your rights, please contact us at:
                </p>
                <p className="mt-4">
                  <span className="text-primary">Email:</span> privacy@thearomastudio.co.za<br />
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

export default PrivacyPolicy;
