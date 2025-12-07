import { useState } from "react";
import Layout from "@/components/Layout";
import { products } from "@/lib/products";
import {
  LayoutDashboard,
  Package,
  Users,
  ShoppingCart,
  TrendingUp,
  DollarSign,
  AlertCircle,
  Plus,
  Search,
  Edit,
  Trash2,
} from "lucide-react";

const AdminDashboard = () => {
  const [activeTab, setActiveTab] = useState("overview");

  const stats = [
    { label: "Total Revenue", value: "R24,580", change: "+12.5%", icon: DollarSign },
    { label: "Orders", value: "156", change: "+8.2%", icon: ShoppingCart },
    { label: "Customers", value: "89", change: "+15.3%", icon: Users },
    { label: "Products", value: products.length.toString(), change: "0%", icon: Package },
  ];

  const recentOrders = [
    { id: "AS12345678", customer: "John Doe", date: "2024-12-05", status: "Processing", total: 650 },
    { id: "AS12345679", customer: "Jane Smith", date: "2024-12-04", status: "Shipped", total: 350 },
    { id: "AS12345680", customer: "Mike Johnson", date: "2024-12-04", status: "Delivered", total: 580 },
    { id: "AS12345681", customer: "Sarah Wilson", date: "2024-12-03", status: "Processing", total: 300 },
  ];

  const lowStockProducts = products.filter((p) => p.stock <= 5);

  const tabs = [
    { id: "overview", label: "Overview", icon: LayoutDashboard },
    { id: "products", label: "Products", icon: Package },
    { id: "orders", label: "Orders", icon: ShoppingCart },
    { id: "customers", label: "Customers", icon: Users },
  ];

  const getStatusColor = (status: string) => {
    switch (status) {
      case "Processing":
        return "bg-amber/20 text-amber";
      case "Shipped":
        return "bg-primary/20 text-primary";
      case "Delivered":
        return "bg-success/20 text-success";
      default:
        return "bg-muted text-muted-foreground";
    }
  };

  return (
    <Layout>
      <section className="py-12">
        <div className="container mx-auto px-4 lg:px-8">
          <div className="flex flex-col lg:flex-row gap-8">
            {/* Sidebar */}
            <div className="lg:w-64 flex-shrink-0">
              <div className="bg-card border border-gold/20 p-4 sticky top-24">
                <h2 className="font-display text-xl text-foreground mb-6 px-4">Admin Panel</h2>
                <nav className="space-y-1">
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
              </div>
            </div>

            {/* Main Content */}
            <div className="flex-grow">
              {activeTab === "overview" && (
                <div className="space-y-8">
                  <h1 className="font-display text-3xl text-foreground">Dashboard Overview</h1>

                  {/* Stats Grid */}
                  <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    {stats.map((stat, index) => (
                      <div key={index} className="bg-card border border-gold/20 p-6">
                        <div className="flex items-center justify-between mb-4">
                          <stat.icon className="text-primary" size={24} />
                          <span className={`font-sans text-xs ${stat.change.startsWith("+") ? "text-success" : "text-muted-foreground"}`}>
                            {stat.change}
                          </span>
                        </div>
                        <p className="font-display text-2xl text-foreground">{stat.value}</p>
                        <p className="font-body text-sm text-muted-foreground">{stat.label}</p>
                      </div>
                    ))}
                  </div>

                  {/* Low Stock Alert */}
                  {lowStockProducts.length > 0 && (
                    <div className="bg-amber/10 border border-amber/30 p-4 flex items-start gap-4">
                      <AlertCircle className="text-amber flex-shrink-0" size={24} />
                      <div>
                        <h3 className="font-display text-lg text-foreground">Low Stock Alert</h3>
                        <p className="font-body text-muted-foreground">
                          {lowStockProducts.length} products are running low on stock
                        </p>
                      </div>
                    </div>
                  )}

                  {/* Recent Orders */}
                  <div className="bg-card border border-gold/20">
                    <div className="p-6 border-b border-gold/10">
                      <h2 className="font-display text-xl text-foreground">Recent Orders</h2>
                    </div>
                    <div className="overflow-x-auto">
                      <table className="w-full">
                        <thead>
                          <tr className="border-b border-gold/10">
                            <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Order ID</th>
                            <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Customer</th>
                            <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Date</th>
                            <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Status</th>
                            <th className="text-right p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Total</th>
                          </tr>
                        </thead>
                        <tbody>
                          {recentOrders.map((order) => (
                            <tr key={order.id} className="border-b border-gold/5 hover:bg-muted/20 transition-colors">
                              <td className="p-4 font-sans text-sm text-foreground">{order.id}</td>
                              <td className="p-4 font-body text-sm text-muted-foreground">{order.customer}</td>
                              <td className="p-4 font-body text-sm text-muted-foreground">{order.date}</td>
                              <td className="p-4">
                                <span className={`px-3 py-1 font-sans text-xs ${getStatusColor(order.status)}`}>
                                  {order.status}
                                </span>
                              </td>
                              <td className="p-4 text-right font-display text-primary">R{order.total}</td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              )}

              {activeTab === "products" && (
                <div className="space-y-6">
                  <div className="flex items-center justify-between">
                    <h1 className="font-display text-3xl text-foreground">Products</h1>
                    <button className="luxury-button flex items-center gap-2">
                      <Plus size={18} />
                      Add Product
                    </button>
                  </div>

                  {/* Search */}
                  <div className="relative">
                    <Search size={18} className="absolute left-4 top-1/2 -translate-y-1/2 text-muted-foreground" />
                    <input
                      type="text"
                      placeholder="Search products..."
                      className="w-full pl-12 pr-4 py-3 luxury-input"
                    />
                  </div>

                  {/* Products Table */}
                  <div className="bg-card border border-gold/20 overflow-x-auto">
                    <table className="w-full">
                      <thead>
                        <tr className="border-b border-gold/10">
                          <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Product</th>
                          <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Brand</th>
                          <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Price</th>
                          <th className="text-left p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Stock</th>
                          <th className="text-right p-4 font-sans text-xs uppercase tracking-wider text-muted-foreground">Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        {products.map((product) => (
                          <tr key={product.id} className="border-b border-gold/5 hover:bg-muted/20 transition-colors">
                            <td className="p-4">
                              <div className="flex items-center gap-3">
                                <img src={product.image} alt={product.name} className="w-12 h-12 object-cover" />
                                <span className="font-display text-foreground">{product.name}</span>
                              </div>
                            </td>
                            <td className="p-4 font-body text-sm text-muted-foreground">{product.brand}</td>
                            <td className="p-4 font-display text-primary">R{product.price}</td>
                            <td className="p-4">
                              <span className={`font-sans text-sm ${product.stock <= 5 ? "text-amber" : "text-success"}`}>
                                {product.stock} units
                              </span>
                            </td>
                            <td className="p-4 text-right">
                              <div className="flex items-center justify-end gap-2">
                                <button className="p-2 text-muted-foreground hover:text-primary transition-colors">
                                  <Edit size={16} />
                                </button>
                                <button className="p-2 text-muted-foreground hover:text-destructive transition-colors">
                                  <Trash2 size={16} />
                                </button>
                              </div>
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              )}

              {activeTab === "orders" && (
                <div className="space-y-6">
                  <h1 className="font-display text-3xl text-foreground">Orders</h1>
                  <div className="bg-card border border-gold/20 p-12 text-center">
                    <ShoppingCart size={48} className="mx-auto text-muted-foreground mb-4" />
                    <p className="font-body text-muted-foreground">Order management coming soon</p>
                  </div>
                </div>
              )}

              {activeTab === "customers" && (
                <div className="space-y-6">
                  <h1 className="font-display text-3xl text-foreground">Customers</h1>
                  <div className="bg-card border border-gold/20 p-12 text-center">
                    <Users size={48} className="mx-auto text-muted-foreground mb-4" />
                    <p className="font-body text-muted-foreground">Customer management coming soon</p>
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>
      </section>
    </Layout>
  );
};

export default AdminDashboard;
