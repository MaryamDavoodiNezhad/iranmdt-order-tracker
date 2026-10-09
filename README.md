# 📦 WooCommerce Order Tracker (REST API & Dynamic Timeline)

A lightweight, modern, and high-performance WooCommerce order tracking plugin built with **Object-Oriented PHP**, **JavaScript (Fetch API)**, and the **WordPress REST API**.

Instead of relying on legacy shortcodes that trigger full-page reloads, this plugin provides a seamless single-page experience featuring a visual CSS status timeline, itemized product details, and direct product permalinks.

---

## ✨ Features

- **🚀 Async Tracking via REST API:** Fetches order details without reloading the page.
- **🎨 Interactive Stepper Timeline:** Beautiful CSS progress timeline mapping WooCommerce order statuses (*Pending*, *Processing*, *Shipped*, *Completed*).
- **🛍️ Itemized Order Breakdown:** Displays purchased items with quantities, totals, shipping costs, and payment methods.
- **🔗 Product Permalinks:** Clickable product links in the summary table leading directly to the product pages.
- **🛡️ Secure & Sanitized:** Input fields sanitized on both front-end and back-end endpoints.
- **⚡ Lightweight & Modular:** Clean OOP architecture separating logic, assets, and REST endpoints.

---

## 🛠️ Tech Stack

- **Back-End:** PHP (OOP), WordPress Plugin API, WooCommerce API, REST API (`register_rest_route`)
- **Front-End:** Vanilla JavaScript (Fetch API, DOM Manipulation), CSS3 (Flexbox & Stepper UI)
- **Tooling & Version Control:** VS Code, Git, GitHub

---

## 🚀 Installation & Usage

1. **Download / Clone Repository:**
   ```bash
   cd wp-content/plugins/
   git clone [https://github.com/MaryamDavoodiNezhad/iranmdt-order-tracker.git](https://github.com/MaryamDavoodiNezhad/iranmdt-order-tracker.git)