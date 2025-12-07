import asadImg from "@/assets/products/asad.jpg";
import vigorousImg from "@/assets/products/vigorous.jpg";
import invincibleImg from "@/assets/products/invincible.jpg";
import sublimeImg from "@/assets/products/sublime.jpg";
import khamrahImg from "@/assets/products/khamrah.jpg";
import najdiaImg from "@/assets/products/najdia.jpg";
import oudAlLaylImg from "@/assets/products/oud-al-layl.jpg";

export interface Product {
  id: string;
  name: string;
  brand: string;
  price: number;
  originalPrice?: number;
  description: string;
  longDescription: string;
  image: string;
  category: "men" | "women" | "unisex";
  notes: {
    top: string[];
    middle: string[];
    base: string[];
  };
  size: string;
  stock: number;
  featured?: boolean;
  new?: boolean;
}

export const products: Product[] = [
  {
    id: "asad-lattafa",
    name: "Asad",
    brand: "Lattafa",
    price: 350,
    description: "A bold and sophisticated fragrance with oriental undertones",
    longDescription: "Asad by Lattafa is a magnificent oriental fragrance that embodies strength and sophistication. This powerful scent opens with a burst of black pepper and pineapple, leading to a heart of iris and patchouli. The base reveals rich notes of vanilla, benzoin, and amber, creating an unforgettable trail of luxury.",
    image: asadImg,
    category: "men",
    notes: {
      top: ["Black Pepper", "Pineapple", "Tobacco"],
      middle: ["Iris", "Patchouli", "Dry Wood"],
      base: ["Vanilla", "Benzoin", "Amber", "Coffee"],
    },
    size: "100ml",
    stock: 8,
    featured: true,
  },
  {
    id: "vigorous-pour-homme",
    name: "Vigorous Pour Homme",
    brand: "Fragrance World",
    price: 280,
    description: "Fresh aquatic notes blended with Mediterranean herbs",
    longDescription: "Vigorous Pour Homme is a refreshing aquatic fragrance inspired by the Mediterranean sea. The opening bursts with citrus and sea notes, while the heart reveals aromatic herbs and jasmine. The dry down presents a sophisticated blend of woody notes and amber.",
    image: vigorousImg,
    category: "men",
    notes: {
      top: ["Bergamot", "Sea Notes", "Grapefruit"],
      middle: ["Jasmine", "Rosemary", "Geranium"],
      base: ["Cedar", "Amber", "Musk"],
    },
    size: "100ml",
    stock: 12,
    new: true,
  },
  {
    id: "invincible-aqua",
    name: "Invincible Aqua",
    brand: "Fragrance World",
    price: 250,
    description: "A victorious scent with fresh and spicy accords",
    longDescription: "Invincible Aqua captures the essence of victory and success. This dynamic fragrance opens with invigorating grapefruit and neroli, transitions through a heart of aromatic herbs, and settles into a powerful base of vetiver and guaiac wood.",
    image: invincibleImg,
    category: "men",
    notes: {
      top: ["Grapefruit", "Neroli", "Mandarin"],
      middle: ["Hedione", "Artemisia", "Pepper"],
      base: ["Vetiver", "Guaiac Wood", "Ambroxan"],
    },
    size: "100ml",
    stock: 5,
  },
  {
    id: "sublime-badee-al-oud",
    name: "Sublime",
    brand: "Badee Al Oud",
    price: 320,
    originalPrice: 380,
    description: "A rich oriental masterpiece with fruity undertones",
    longDescription: "Sublime by Badee Al Oud is an exquisite oriental fragrance that tells a story of opulence. Opening with luscious raspberry and saffron, it unveils a heart of Bulgarian rose and jasmine. The base is an addictive blend of oud, vanilla, and sandalwood.",
    image: sublimeImg,
    category: "women",
    notes: {
      top: ["Raspberry", "Saffron", "Bergamot"],
      middle: ["Rose", "Jasmine", "Peony"],
      base: ["Oud", "Vanilla", "Sandalwood", "Musk"],
    },
    size: "100ml",
    stock: 3,
    featured: true,
  },
  {
    id: "khamrah",
    name: "Khamrah",
    brand: "Lattafa",
    price: 300,
    description: "An intoxicating blend of spices and sweet amber",
    longDescription: "Khamrah by Lattafa is an intoxicating elixir that captivates the senses. This gourmand-oriental fragrance opens with cinnamon and nutmeg, weaving through a heart of praline and dates. The base is a warm embrace of vanilla, tonka, and benzoin.",
    image: khamrahImg,
    category: "unisex",
    notes: {
      top: ["Cinnamon", "Nutmeg", "Bergamot"],
      middle: ["Praline", "Dates", "Tuberose"],
      base: ["Vanilla", "Tonka Bean", "Benzoin", "Myrrh"],
    },
    size: "50ml",
    stock: 15,
    featured: true,
    new: true,
  },
  {
    id: "najdia",
    name: "Najdia",
    brand: "Lattafa",
    price: 300,
    description: "A modern aromatic fragrance with woody elegance",
    longDescription: "Najdia by Lattafa is a sophisticated aromatic fragrance that embodies modern elegance. The opening sparkles with fresh citrus and lavender, leading to a heart of geranium and sage. The dry down reveals a refined base of patchouli, vetiver, and amber.",
    image: najdiaImg,
    category: "men",
    notes: {
      top: ["Lemon", "Lavender", "Apple"],
      middle: ["Geranium", "Sage", "Violet Leaf"],
      base: ["Patchouli", "Vetiver", "Amber"],
    },
    size: "100ml",
    stock: 7,
  },
  {
    id: "oud-al-layl",
    name: "Oud Al Layl",
    brand: "Ard Al Zaafaran",
    price: 350,
    description: "A nocturnal oud experience with rich oriental notes",
    longDescription: "Oud Al Layl translates to 'Oud of the Night' and truly captures the mystery of Arabian nights. This luxurious fragrance opens with saffron and rose, reveals a heart of premium oud and sandalwood, and closes with a base of amber and musk.",
    image: oudAlLaylImg,
    category: "unisex",
    notes: {
      top: ["Saffron", "Rose", "Bergamot"],
      middle: ["Oud", "Sandalwood", "Cedar"],
      base: ["Amber", "Musk", "Vanilla", "Leather"],
    },
    size: "100ml",
    stock: 4,
    featured: true,
  },
];

export const getProductById = (id: string): Product | undefined => {
  return products.find((p) => p.id === id);
};

export const getFeaturedProducts = (): Product[] => {
  return products.filter((p) => p.featured);
};

export const getNewProducts = (): Product[] => {
  return products.filter((p) => p.new);
};

export const getProductsByCategory = (category: string): Product[] => {
  if (category === "all") return products;
  return products.filter((p) => p.category === category);
};
