import { useState } from "react";
import Layout from "@/components/Layout";
import { Mail, Phone, MapPin, Clock, Send } from "lucide-react";
import { toast } from "@/hooks/use-toast";

const Contact = () => {
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    subject: "",
    message: "",
  });

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);

    // Simulate form submission
    await new Promise((resolve) => setTimeout(resolve, 1500));

    toast({
      title: "Message sent!",
      description: "We'll get back to you as soon as possible.",
    });

    setFormData({ name: "", email: "", subject: "", message: "" });
    setIsSubmitting(false);
  };

  const contactInfo = [
    {
      icon: MapPin,
      title: "Visit Us",
      lines: ["123 Luxury Lane, Sandton", "Johannesburg, South Africa"],
    },
    {
      icon: Phone,
      title: "Call Us",
      lines: ["+27 82 956 6758", "+27 79 624 6090"],
    },
    {
      icon: Mail,
      title: "Email Us",
      lines: ["info@thearomastudio.co.za", "orders@thearomastudio.co.za"],
    },
    {
      icon: Clock,
      title: "Business Hours",
      lines: ["Mon - Fri: 9:00 AM - 6:00 PM", "Sat: 10:00 AM - 3:00 PM"],
    },
  ];

  return (
    <Layout>
      {/* Hero */}
      <section className="py-20 bg-card border-b border-gold/10">
        <div className="container mx-auto px-4 lg:px-8 text-center">
          <p className="font-sans text-xs uppercase tracking-[0.3em] text-primary mb-4">
            Get in Touch
          </p>
          <h1 className="font-display text-5xl md:text-6xl text-foreground mb-6">
            Contact Us
          </h1>
          <p className="font-body text-lg text-muted-foreground max-w-2xl mx-auto">
            Have questions about our fragrances or need assistance with your order? We're here to help.
          </p>
        </div>
      </section>

      <section className="py-20">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12">
            {/* Contact Form */}
            <div className="bg-card border border-gold/20 p-8">
              <h2 className="font-display text-2xl text-foreground mb-6">Send Us a Message</h2>
              <form onSubmit={handleSubmit} className="space-y-6">
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <input
                    type="text"
                    placeholder="Your Name"
                    required
                    value={formData.name}
                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                    className="px-4 py-3 luxury-input"
                  />
                  <input
                    type="email"
                    placeholder="Your Email"
                    required
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    className="px-4 py-3 luxury-input"
                  />
                </div>
                <input
                  type="text"
                  placeholder="Subject"
                  required
                  value={formData.subject}
                  onChange={(e) => setFormData({ ...formData, subject: e.target.value })}
                  className="w-full px-4 py-3 luxury-input"
                />
                <textarea
                  placeholder="Your Message"
                  required
                  rows={6}
                  value={formData.message}
                  onChange={(e) => setFormData({ ...formData, message: e.target.value })}
                  className="w-full px-4 py-3 luxury-input resize-none"
                />
                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="luxury-button flex items-center justify-center gap-2 w-full disabled:opacity-50"
                >
                  {isSubmitting ? (
                    <>
                      <div className="w-5 h-5 border-2 border-primary-foreground/30 border-t-primary-foreground rounded-full animate-spin" />
                      Sending...
                    </>
                  ) : (
                    <>
                      <Send size={18} />
                      Send Message
                    </>
                  )}
                </button>
              </form>
            </div>

            {/* Contact Info */}
            <div className="space-y-8">
              <div className="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {contactInfo.map((info, index) => (
                  <div
                    key={index}
                    className="bg-card border border-gold/20 p-6 group hover:border-gold/40 transition-colors"
                  >
                    <div className="w-12 h-12 mb-4 rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                      <info.icon size={24} className="text-primary" />
                    </div>
                    <h3 className="font-display text-lg text-foreground mb-2">{info.title}</h3>
                    {info.lines.map((line, lineIndex) => (
                      <p key={lineIndex} className="font-body text-muted-foreground">
                        {line}
                      </p>
                    ))}
                  </div>
                ))}
              </div>

              {/* Map Placeholder */}
              <div className="bg-card border border-gold/20 p-8 h-64 flex items-center justify-center">
                <div className="text-center">
                  <MapPin size={48} className="mx-auto text-primary mb-4" />
                  <p className="font-body text-muted-foreground">
                    Interactive map would be displayed here
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* FAQ Section */}
      <section className="py-20 bg-card border-t border-gold/10">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="text-center mb-12">
            <h2 className="font-display text-3xl text-foreground">Frequently Asked Questions</h2>
          </div>
          <div className="max-w-3xl mx-auto space-y-6">
            {[
              {
                q: "Are all your fragrances authentic?",
                a: "Yes, every fragrance in our collection is 100% authentic and sourced directly from authorized distributors.",
              },
              {
                q: "How long does shipping take?",
                a: "We ship nationwide within South Africa. Orders are typically delivered within 3-5 business days.",
              },
              {
                q: "What is your return policy?",
                a: "We accept returns of unopened products within 14 days of delivery. Please see our Refund Policy for details.",
              },
            ].map((faq, index) => (
              <div key={index} className="border-b border-gold/10 pb-6">
                <h3 className="font-display text-lg text-foreground mb-2">{faq.q}</h3>
                <p className="font-body text-muted-foreground">{faq.a}</p>
              </div>
            ))}
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default Contact;
