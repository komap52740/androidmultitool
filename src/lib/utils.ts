import { clsx, type ClassValue } from "clsx";
import { twMerge } from "tailwind-merge";

export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs));
}

export function formatPrice(price: number) {
  return new Intl.NumberFormat("ru-RU").format(price);
}

export function formatDateTime(date: Date | string) {
  return new Intl.DateTimeFormat("ru-RU", {
    dateStyle: "medium",
    timeStyle: "short",
  }).format(new Date(date));
}

export function formatDuration(hours: number) {
  if (hours < 24) {
    const unit = hours === 1 ? "час" : hours < 5 ? "часа" : "часов";
    return `${hours} ${unit}`;
  }

  const days = hours / 24;

  if (Number.isInteger(days)) {
    const unit = days === 1 ? "день" : days < 5 ? "дня" : "дней";
    return `${days} ${unit}`;
  }

  return `${hours} часов`;
}
