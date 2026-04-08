```markdown
# Design System Specification: The Kinetic Editorial

## 1. Overview & Creative North Star
The Creative North Star for this design system is **"The Kinetic Editorial."** 

Unlike standard ticket platforms that feel like rigid spreadsheets, this system treats sports as a high-end, lived experience. We balance the raw energy of the stadium with the sophisticated grace of a premium concierge. The "Template Look" is our enemy; we break it through **intentional asymmetry**, where imagery might slightly bleed off-grid, and **tonal depth**, where layers feel like stacked sheets of premium matte paper rather than flat digital boxes. This system is designed to breathe, using generous whitespace to command authority and ease the cognitive load of bilingual (Arabic/English) navigation.

---

### 2. Colors & Surface Philosophy
We move beyond flat UI by using a "Living Palette." Colors are not just fills; they are indicators of physical depth and urgency.

*   **The "No-Line" Rule:** Explicitly prohibit 1px solid borders for sectioning. Boundaries must be defined solely through background color shifts. For example, a `surface-container-low` section should sit on a `surface` background to create a "pocket" of content without a harsh line.
*   **Surface Hierarchy & Nesting:** Treat the UI as a series of physical layers. Use `surface-container-lowest` for the base background and `surface-container-highest` for elevated interactive components.
*   **The "Glass & Gradient" Rule:** To achieve a premium "soul," hero sections and primary CTAs should utilize controlled gradients (transitioning from `primary` to `primary-container`). For floating overlays, use **Glassmorphism**: semi-transparent surface colors with a `20px` backdrop-blur to allow the stadium energy to bleed through the UI.

**Key Tokens:**
- **Primary (Midnight):** `#000000` (Core Brand & High-Contrast Typography)
- **Secondary (Navy):** `#4f5e80` (Supporting UI & Interactive Elements)
- **Tertiary (Mint/Green):** `#000000` / `#009668` (Availability & Action)
- **Surface Tiers:** From `surface-container-lowest` (#ffffff) to `surface-dim` (#d8dadc).

---

### 3. Typography: The Editorial Voice
Typography is the backbone of our bilingual identity. We pair **Plus Jakarta Sans** (English) with highly legible, modern Arabic counterparts to ensure a balanced weight across LTR and RTL layouts.

*   **Display (The Roar):** Use `display-lg` (3.5rem) with tight letter-spacing for hero headlines. This conveys the "Bold & Confident" spirit of sports.
*   **Headlines (The Narrative):** `headline-md` (1.75rem) should be used for section titles, providing an editorial feel that guides the eye.
*   **Body (The Detail):** Use `body-lg` (1rem) with a leading factor of 1.6x. Generous leading is non-negotiable for readability in both scripts, preventing the "cramped" look common in booking engines.
*   **Hierarchy Tip:** Contrast a `display-sm` headline with a `label-md` uppercase sub-header to create a sophisticated, high-end rhythmic shift.

---

### 4. Elevation & Depth
We reject traditional "drop shadows" in favor of **Tonal Layering** and **Ambient Light.**

*   **The Layering Principle:** Place a `surface-container-lowest` card on a `surface-container-low` section. This creates a soft, natural "lift" that feels integrated into the environment.
*   **Ambient Shadows:** When a floating element (like a ticket picker) is required, use a shadow with a blur value of `40px-60px` at `4-6%` opacity. The shadow color should be a tinted version of the `on-surface` color, never a generic neutral gray.
*   **The "Ghost Border" Fallback:** If a border is required for accessibility, use the `outline-variant` token at **15% opacity**. High-contrast, 100% opaque borders are strictly forbidden.
*   **Asymmetry:** Position images or decorative elements slightly off-center (e.g., using a `10` or `12` spacing token on one side and a `16` on the other) to create a "human-made" feel.

---

### 5. Components

#### **Buttons**
*   **Primary:** Solid `primary` fill with `surface-container-lowest` text. Radius: `xl` (1.5rem) for a modern, pill-like feel.
*   **Secondary:** `surface-container-high` fill with `primary` text. No border.
*   **State:** On hover, use a subtle gradient shift rather than a flat color change to maintain the "premium" feel.

#### **Cards (The "Match Day" Card)**
*   **Rule:** Forbid the use of divider lines.
*   **Structure:** Use vertical white space (`spacing-6`) to separate the team logo from the match details. Use `surface-container-lowest` for the card body against a `surface-container-low` background.

#### **Input Fields**
*   **Style:** Minimalist. Use `surface-container-highest` as a subtle fill.
*   **Focus:** Instead of a thick border, use a soft glow (shadow) of the `secondary` color and a subtle tonal shift in the background.

#### **The "Seat Picker" Component**
*   Use a high-contrast `tertiary` (Vibrant Green) for available seats. 
*   Incorporate **Glassmorphism** for the seat detail tooltip to ensure it feels light and "floats" above the stadium map.

---

### 6. Do's and Don'ts

**Do:**
*   **Do** use the `24` (8.5rem) spacing token for hero margins to create "Luxury Space."
*   **Do** ensure that the Arabic (RTL) typography weight visually matches the English (LTR) weight.
*   **Do** use `rounded-xl` (1.5rem) for main containers to keep the interface "Soft" and "Human."

**Don't:**
*   **Don't** use 1px solid borders to separate content; use background shifts.
*   **Don't** use pure black for shadows; use a diluted tint of the brand navy.
*   **Don't** cram content. If in doubt, increase the spacing token by one level.
*   **Don't** use standard "Alert Red" for everything; reserve it for critical errors, using `secondary` for neutral urgency.

---

### 7. Spacing & Radius Summary
*   **Base Radius:** `lg` (1rem) for small components; `xl` (1.5rem) for main cards and sections.
*   **Signature Spacing:** Use `spacing-5` (1.7rem) as your default "breathing room" between related elements. Use `spacing-12` (4rem) to separate major sections.

This system is not a set of constraints, but a framework for **intentional elegance.** Every pixel should feel like it was placed by a designer, not a grid.```