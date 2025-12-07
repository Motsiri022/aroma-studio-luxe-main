import { useState } from "react";
import { Link, useNavigate } from "react-router-dom";
import Layout from "@/components/Layout";
import { User, Package, Heart, Settings, LogOut, ChevronRight, MapPin, CreditCard } from "lucide-react";
import { toast } from "@/hooks/use-toast";

const Profile = () => {
  const navigate = useNavigate();
  const [activeTab, setActiveTab] = useState("orders");

  // Mock user data
  const user = {
    firstName: "John",
    lastName: "Doe",
    email: "john.doe@email.com",
    phone: "+27 82 956 6758",
    joinedDate: "December 2024",
  };

  // Mock orders
  const orders = [
    {
      id: "AS12345678",
      date: "2024-12-01",
      status: "Delivered",
      total: 650,
      items: 2,
    },
    {
      id: "AS12345679",
      date: "2024-11-15",
      status: "Delivered",
      total: 350,
      items: 1,
    },
  ];

  const handleLogout = () => {
    toast({
      title: "Logged out",
      description: "You have been successfully logged out.",
    });
    navigate("/");
  };

  const tabs = [
    { id: "orders", label: "Orders", icon: Package },
    { id: "wishlist", label: "Wishlist", icon: Heart },
    { id: "settings", label: "Settings", icon: Settings },
  ];

  return (
    <Layout>
      <section className="py-12">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="max-w-6xl mx-auto">
            <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
              {/* Sidebar */}
              <div className="lg:col-span-1">
                <div className="bg-card border border-gold/20 p-6 sticky top-24">
                  {/* User Info */}
                  <div className="text-center pb-6 border-b border-gold/10">
                    <div className="w-20 h-20 mx-auto mb-4 rounded-full bg-primary/20 flex items-center justify-center">
                      <User size={32} className="text-primary" />
                    </div>
                    <h2 className="font-display text-xl text-foreground">
                      {user.firstName} {user.lastName}
                    </h2>
                    <p className="font-body text-sm text-muted-foreground">{user.email}</p>
                    <p className="font-body text-xs text-muted-foreground mt-2">
                      Member since {user.joinedDate}
                    </p>
                  </div>

                  {/* Navigation */}
                  <nav className="py-6 space-y-2">
                    {tabs.map((tab) => (
                      <button
                        key={tab.id}
                        onClick={() => setActiveTab(tab.id)}
                        className={`w-full flex items-center gap-3 px-4 py-3 font-sans text-sm transition-colors ${
                          activeTab === tab.id
                            ? "bg-primary/10 text-primary"
                            : "text-muted-foreground hover:text-foreground hover:bg-muted/30"
                        }`}
                      >
                        <tab.icon size={18} />
                        {tab.label}
                      </button>
                    ))}
                  </nav>

                  {/* Logout */}
                  <button
                    onClick={handleLogout}
                    className="w-full flex items-center gap-3 px-4 py-3 font-sans text-sm text-destructive hover:bg-destructive/10 transition-colors"
                  >
                    <LogOut size={18} />
                    Sign Out
                  </button>
                </div>
              </div>

              {/* Content */}
              <div className="lg:col-span-3">
                {activeTab === "orders" && (
                  <div className="space-y-6">
                    <h1 className="font-display text-3xl text-foreground">Order History</h1>
                    
                    {orders.length > 0 ? (
                      <div className="space-y-4">
                        {orders.map((order) => (
                          <div
                            key={order.id}
                            className="bg-card border border-gold/20 p-6 flex flex-col md:flex-row md:items-center justify-between gap-4"
                          >
                            <div>
                              <p className="font-display text-lg text-foreground">{order.id}</p>
                              <p className="font-body text-sm text-muted-foreground">
                                {order.items} {order.items === 1 ? "item" : "items"} • {order.date}
                              </p>
                            </div>
                            <div className="flex items-center gap-6">
                              <span className="px-3 py-1 bg-success/20 text-success font-sans text-sm">
                                {order.status}
                              </span>
                              <span className="font-display text-xl text-primary">R{order.total}</span>
                              <ChevronRight size={18} className="text-muted-foreground" />
                            </div>
                          </div>
                        ))}
                      </div>
                    ) : (
                      <div className="bg-card border border-gold/20 p-12 text-center">
                        <Package size={48} className="mx-auto text-muted-foreground mb-4" />
                        <p className="font-body text-muted-foreground">No orders yet</p>
                        <Link to="/shop" className="luxury-button mt-6 inline-block">
                          Start Shopping
                        </Link>
                      </div>
                    )}
                  </div>
                )}

                {activeTab === "wishlist" && (
                  <div className="space-y-6">
                    <h1 className="font-display text-3xl text-foreground">Wishlist</h1>
                    <div className="bg-card border border-gold/20 p-12 text-center">
                      <Heart size={48} className="mx-auto text-muted-foreground mb-4" />
                      <p className="font-body text-muted-foreground">Your wishlist is empty</p>
                      <Link to="/shop" className="luxury-button mt-6 inline-block">
                        Browse Fragrances
                      </Link>
                    </div>
                  </div>
                )}

                {activeTab === "settings" && (
                  <div className="space-y-8">
                    <h1 className="font-display text-3xl text-foreground">Account Settings</h1>
                    
                    {/* Personal Info */}
                    <div className="bg-card border border-gold/20 p-6 space-y-6">
                      <h2 className="font-display text-xl text-foreground flex items-center gap-2">
                        <User size={20} className="text-primary" />
                        Personal Information
                      </h2>
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input
                          type="text"
                          defaultValue={user.firstName}
                          placeholder="First Name"
                          className="px-4 py-3 luxury-input"
                        />
                        <input
                          type="text"
                          defaultValue={user.lastName}
                          placeholder="Last Name"
                          className="px-4 py-3 luxury-input"
                        />
                        <input
                          type="email"
                          defaultValue={user.email}
                          placeholder="Email"
                          className="px-4 py-3 luxury-input"
                        />
                        <input
                          type="tel"
                          defaultValue={user.phone}
                          placeholder="Phone"
                          className="px-4 py-3 luxury-input"
                        />
                      </div>
                      <button className="luxury-button">Save Changes</button>
                    </div>

                    {/* Addresses */}
                    <div className="bg-card border border-gold/20 p-6 space-y-6">
                      <h2 className="font-display text-xl text-foreground flex items-center gap-2">
                        <MapPin size={20} className="text-primary" />
                        Saved Addresses
                      </h2>
                      <p className="font-body text-muted-foreground">No saved addresses</p>
                      <button className="luxury-button-outline">Add Address</button>
                    </div>

                    {/* Payment Methods */}
                    <div className="bg-card border border-gold/20 p-6 space-y-6">
                      <h2 className="font-display text-xl text-foreground flex items-center gap-2">
                        <CreditCard size={20} className="text-primary" />
                        Payment Methods
                      </h2>
                      <p className="font-body text-muted-foreground">No saved payment methods</p>
                      <button className="luxury-button-outline">Add Payment Method</button>
                    </div>
                  </div>
                )}
              </div>
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default Profile;
