import { useState } from "react";
import { Link } from "react-router-dom";
import Layout from "@/components/Layout";
import { Mail, ArrowLeft, CheckCircle } from "lucide-react";
import { toast } from "@/hooks/use-toast";
import logoImg from "@/assets/logo.jpg";

const ResetPassword = () => {
  const [email, setEmail] = useState("");
  const [isLoading, setIsLoading] = useState(false);
  const [isSubmitted, setIsSubmitted] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsLoading(true);

    // Simulate password reset email
    await new Promise((resolve) => setTimeout(resolve, 1500));

    setIsSubmitted(true);
    setIsLoading(false);
  };

  return (
    <Layout>
      <section className="min-h-[80vh] flex items-center justify-center py-20">
        <div className="container mx-auto px-4">
          <div className="max-w-md mx-auto">
            {/* Logo */}
            <div className="text-center mb-10">
              <img src={logoImg} alt="The Aroma Studio" className="w-20 h-20 mx-auto mb-6" />
              {isSubmitted ? (
                <>
                  <div className="w-16 h-16 mx-auto mb-6 rounded-full bg-success/20 flex items-center justify-center">
                    <CheckCircle size={32} className="text-success" />
                  </div>
                  <h1 className="font-display text-3xl text-foreground">Check Your Email</h1>
                  <p className="font-body text-muted-foreground mt-2">
                    We've sent a password reset link to <span className="text-primary">{email}</span>
                  </p>
                </>
              ) : (
                <>
                  <h1 className="font-display text-3xl text-foreground">Reset Password</h1>
                  <p className="font-body text-muted-foreground mt-2">
                    Enter your email and we'll send you a reset link
                  </p>
                </>
              )}
            </div>

            {!isSubmitted ? (
              /* Form */
              <form onSubmit={handleSubmit} className="space-y-6">
                <div className="relative">
                  <Mail size={18} className="absolute left-4 top-1/2 -translate-y-1/2 text-muted-foreground" />
                  <input
                    type="email"
                    placeholder="Email Address"
                    required
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    className="w-full pl-12 pr-4 py-4 luxury-input"
                  />
                </div>

                <button
                  type="submit"
                  disabled={isLoading}
                  className="luxury-button w-full flex items-center justify-center gap-2 disabled:opacity-50"
                >
                  {isLoading ? (
                    <>
                      <div className="w-5 h-5 border-2 border-primary-foreground/30 border-t-primary-foreground rounded-full animate-spin" />
                      Sending...
                    </>
                  ) : (
                    "Send Reset Link"
                  )}
                </button>
              </form>
            ) : (
              <div className="space-y-6">
                <p className="font-body text-center text-muted-foreground">
                  Didn't receive the email?{" "}
                  <button
                    onClick={() => setIsSubmitted(false)}
                    className="text-primary hover:text-gold-light transition-colors"
                  >
                    Try again
                  </button>
                </p>
              </div>
            )}

            {/* Back to Login */}
            <div className="mt-8 text-center">
              <Link
                to="/login"
                className="inline-flex items-center gap-2 font-body text-muted-foreground hover:text-primary transition-colors"
              >
                <ArrowLeft size={16} />
                Back to Login
              </Link>
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default ResetPassword;
