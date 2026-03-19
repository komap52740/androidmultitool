export type PlanView = {
  id: string;
  name: string;
  hours: number;
  price: number;
  isPopular: boolean;
  isActive: boolean;
  sortOrder: number;
};

export type ProductView = {
  id: string;
  name: string;
  slug: string;
  description: string;
  longDesc?: string | null;
  icon?: string | null;
  category: string;
  isActive: boolean;
  sortOrder: number;
  updatedAt: Date;
  plans: PlanView[];
};

export type OrderView = {
  id: string;
  orderNumber: string;
  email: string;
  telegram: string;
  comment?: string | null;
  status: string;
  totalPrice: number;
  paidAt?: Date | null;
  createdAt: Date;
  product: ProductView;
  plan: PlanView;
};
