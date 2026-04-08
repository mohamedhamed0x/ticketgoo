/**
 * Ticket Selection & Checkout Logic
 * Handles ticket filters, sorting, cart sync, map interactions, and checkout flow.
 */

document.addEventListener("DOMContentLoaded", () => {
    const checkoutForm = document.getElementById("checkout-form");
    if (!checkoutForm) {
        return;
    }

    const contactInfoUrl =
        checkoutForm.dataset.contactUrl ||
        checkoutForm.getAttribute("action") ||
        "";
    const cartSyncUrl = checkoutForm.dataset.cartUrl || "";
    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";

    const ticketRows = Array.from(document.querySelectorAll(".tribe-ticket"));
    const hiddenInputsContainer = document.getElementById(
        "hidden-ticket-inputs"
    );
    const btnContinue = document.getElementById("btn-continue-checkout");

    const floatingBar = document.getElementById("floating-checkout-bar");
    const floatingCartCount = document.getElementById("floating-cart-count");
    const floatingCartTotal = document.getElementById("floating-cart-total");

    const amountFilter = document.getElementById("amount-filter");
    const minPriceFilter = document.getElementById("price-min-filter");
    const maxPriceFilter = document.getElementById("price-max-filter");
    const minPriceLabel = document.getElementById("price-min-label");
    const maxPriceLabel = document.getElementById("price-max-label");
    const categoryFilterSelect = document.getElementById(
        "category-filter-select"
    );
    const ticketTypeFilterSelect = document.getElementById(
        "ticket-type-filter-select"
    );
    const perksFilterCheckboxes = Array.from(
        document.querySelectorAll(".perks-filter-checkbox")
    );
    const sortPriceToggle = document.getElementById("sort-price-toggle");
    const listingsCount = document.getElementById("ticket-listings-count");
    const ticketListings = document.getElementById("ticket-listings");

    const currencySymbol =
        ticketRows[0]?.getAttribute("data-ticket-currency") || "$";
    const feePercent = 5;

    const cart = {};

    const notify = (message, type = "error") => {
        if (typeof window.showToast === "function") {
            window.showToast(message, type);
            return;
        }
        alert(message);
    };

    const normalize = (value) =>
        String(value || "")
            .trim()
            .toLowerCase();

    const getPerkTokens = (row) =>
        normalize(row.getAttribute("data-perks"))
            .split("|")
            .map((token) => token.trim())
            .filter(Boolean);

    const getRowSectionIds = (row) => {
        try {
            const parsed = JSON.parse(
                row.getAttribute("data-section-ids") || "[]"
            );
            return Array.isArray(parsed)
                ? parsed.map((item) => normalize(item))
                : [];
        } catch (error) {
            return [];
        }
    };

    const rowMatchesSection = (row, sectionId) => {
        const normalizedSectionId = normalize(sectionId);
        if (!normalizedSectionId) {
            return false;
        }

        const rowSectionIds = getRowSectionIds(row);
        const rowCategory = normalize(
            row.getAttribute("data-category-name")
        ).replace(/\s+/g, "");

        return (
            rowSectionIds.includes(normalizedSectionId) ||
            (rowCategory !== "" && normalizedSectionId.includes(rowCategory))
        );
    };

    let activeMapLinkedRows = [];

    const clearMapLinkedRows = () => {
        activeMapLinkedRows.forEach((row) => {
            row.classList.remove("map-hover-linked");
            row.style.order = "";
        });

        activeMapLinkedRows = [];
    };

    const setMapLinkedRows = (linkedRows) => {
        clearMapLinkedRows();

        if (!Array.isArray(linkedRows) || linkedRows.length === 0) {
            return;
        }

        linkedRows.forEach((row) => {
            row.classList.add("map-hover-linked");
            row.style.order = "-1";
        });

        activeMapLinkedRows = linkedRows;
    };

    const setRowSelectionState = (row, quantity) => {
        if (quantity > 0) {
            row.classList.add("is-selected");
        } else {
            row.classList.remove("is-selected");
        }
    };

    const updateCartUI = () => {
        let totalItems = 0;
        let subtotal = 0;

        if (hiddenInputsContainer) {
            hiddenInputsContainer.innerHTML = "";
        }

        Object.entries(cart).forEach(([id, item]) => {
            if (item.quantity > 0) {
                totalItems += item.quantity;
                subtotal += item.quantity * item.price;

                const hiddenInput = document.createElement("input");
                hiddenInput.type = "hidden";
                hiddenInput.name = `tickets[${id}]`;
                hiddenInput.value = String(item.quantity);
                hiddenInputsContainer?.appendChild(hiddenInput);
            }
        });

        const feeAmount = subtotal * (feePercent / 100);
        const finalTotal = subtotal + feeAmount;

        if (floatingBar) {
            floatingBar.classList.toggle("translate-y-full", totalItems === 0);
            floatingBar.classList.toggle("translate-y-0", totalItems > 0);
        }

        if (floatingCartCount) {
            floatingCartCount.textContent = String(totalItems);
        }

        if (floatingCartTotal) {
            floatingCartTotal.textContent = `${currencySymbol}${finalTotal.toFixed(
                2
            )}`;
        }

        if (btnContinue) {
            btnContinue.disabled = totalItems === 0;
        }
    };

    ticketRows.forEach((row) => {
        const id = row.getAttribute("data-ticket-id");
        if (!id) {
            return;
        }

        const price = parseFloat(row.getAttribute("data-ticket-price") || "0");
        const name = row.getAttribute("data-ticket-name") || "Ticket";
        const color = row.getAttribute("data-color") || "#5E45B0";
        const min = parseInt(row.getAttribute("data-min") || "1", 10);
        const max = parseInt(row.getAttribute("data-max") || "0", 10);

        const qtySelect = row.querySelector(".ticket-qty-select");
        const buyNowButton = row.querySelector(".ticket-buy-now-btn");

        if (!qtySelect) {
            return;
        }

        const initialQty = parseInt(
            row.getAttribute("data-ticket-quantity") || qtySelect.value || "0",
            10
        );

        cart[id] = {
            id,
            name,
            price,
            color,
            quantity: 0,
        };

        const updateQuantity = (nextQty) => {
            let quantity = Number.isFinite(nextQty) ? nextQty : 0;

            if (quantity < 0) {
                quantity = 0;
            }
            if (quantity > max) {
                quantity = max;
            }

            qtySelect.value = String(quantity);
            cart[id].quantity = quantity;
            setRowSelectionState(row, quantity);
            updateCartUI();
        };

        qtySelect.addEventListener("change", () => {
            updateQuantity(parseInt(qtySelect.value || "0", 10));
        });

        if (buyNowButton) {
            buyNowButton.addEventListener("click", () => {
                if (cart[id].quantity === 0 && max >= min) {
                    updateQuantity(min);
                }

                void proceedToCheckout(buyNowButton);
            });
        }

        updateQuantity(initialQty);
    });

    const syncCartToSession = async () => {
        if (!cartSyncUrl) {
            return;
        }

        for (const item of Object.values(cart)) {
            const response = await fetch(cartSyncUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                    Accept: "application/json",
                },
                body: JSON.stringify({
                    ticket_id: Number(item.id),
                    quantity: Number(item.quantity),
                }),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                throw new Error(data.message || "Unable to update your cart.");
            }
        }
    };

    const proceedToCheckout = async (triggerButton = null) => {
        const hasSelection = Object.values(cart).some(
            (item) => item.quantity > 0
        );

        if (!hasSelection) {
            notify("Please select at least one ticket.", "warning");
            return;
        }

        const originalHtml = triggerButton ? triggerButton.innerHTML : "";

        if (triggerButton) {
            triggerButton.disabled = true;
            triggerButton.innerHTML =
                '<span class="animate-pulse">Processing...</span>';
        }

        try {
            await syncCartToSession();

            if (contactInfoUrl) {
                window.location.href = contactInfoUrl;
                return;
            }

            checkoutForm.submit();
        } catch (error) {
            notify(error.message || "Unable to continue checkout.", "error");

            if (triggerButton) {
                triggerButton.disabled = false;
                triggerButton.innerHTML = originalHtml;
            }
        }
    };

    if (btnContinue) {
        btnContinue.addEventListener("click", () => {
            void proceedToCheckout(btnContinue);
        });
    }

    const updatePriceLabels = () => {
        if (!minPriceFilter || !maxPriceFilter) {
            return;
        }

        if (minPriceLabel) {
            minPriceLabel.textContent = `${currencySymbol}${Number(
                minPriceFilter.value
            ).toFixed(2)}`;
        }

        if (maxPriceLabel) {
            maxPriceLabel.textContent = `${currencySymbol}${Number(
                maxPriceFilter.value
            ).toFixed(2)}`;
        }
    };

    const clampPriceRange = (changedInput) => {
        if (!minPriceFilter || !maxPriceFilter) {
            return;
        }

        let minValue = Number(minPriceFilter.value);
        let maxValue = Number(maxPriceFilter.value);

        if (minValue > maxValue) {
            if (changedInput === minPriceFilter) {
                maxValue = minValue;
                maxPriceFilter.value = String(maxValue);
            } else {
                minValue = maxValue;
                minPriceFilter.value = String(minValue);
            }
        }
    };

    const applyTicketFilters = () => {
        const selectedAmount = amountFilter
            ? parseInt(amountFilter.value || "0", 10)
            : 0;
        const selectedMinPrice = minPriceFilter
            ? Number(minPriceFilter.value || "0")
            : Number.NEGATIVE_INFINITY;
        const selectedMaxPrice = maxPriceFilter
            ? Number(maxPriceFilter.value || "0")
            : Number.POSITIVE_INFINITY;
        const hasPriceFilter = Boolean(minPriceFilter && maxPriceFilter);

        const selectedCategory = normalize(categoryFilterSelect?.value || "");
        const selectedTicketType = normalize(
            ticketTypeFilterSelect?.value || ""
        );

        const selectedPerks = perksFilterCheckboxes
            .filter((checkbox) => checkbox.checked)
            .map((checkbox) => normalize(checkbox.value));

        let visibleCount = 0;

        ticketRows.forEach((row) => {
            const rowAmount = parseInt(
                row.getAttribute("data-amount") || "0",
                10
            );
            const rowPrice = Number(row.getAttribute("data-price") || "0");
            const rowCategory = normalize(
                row.getAttribute("data-category-name")
            );
            const rowTicketType = normalize(
                row.getAttribute("data-ticket-type")
            );
            const rowPerks = getPerkTokens(row);

            const matchesAmount =
                selectedAmount === 0 || rowAmount >= selectedAmount;
            const matchesPrice =
                !hasPriceFilter ||
                (rowPrice >= selectedMinPrice && rowPrice <= selectedMaxPrice);
            const matchesCategory =
                selectedCategory === "" || rowCategory === selectedCategory;
            const matchesTicketType =
                selectedTicketType === "" ||
                rowTicketType === selectedTicketType;
            const matchesPerks =
                selectedPerks.length === 0 ||
                selectedPerks.every((perk) => rowPerks.includes(perk));

            const shouldShow =
                matchesAmount &&
                matchesPrice &&
                matchesCategory &&
                matchesTicketType &&
                matchesPerks;

            row.style.display = shouldShow ? "" : "none";

            if (shouldShow) {
                visibleCount += 1;
            }
        });

        if (listingsCount) {
            listingsCount.textContent = String(visibleCount);
        }
    };

    const sortRowsByPrice = (direction) => {
        if (!ticketListings) {
            return;
        }

        const sortedRows = [...ticketRows].sort((rowA, rowB) => {
            const priceA = Number(rowA.getAttribute("data-price") || "0");
            const priceB = Number(rowB.getAttribute("data-price") || "0");
            return direction === "desc" ? priceB - priceA : priceA - priceB;
        });

        sortedRows.forEach((row) => ticketListings.appendChild(row));
    };

    if (amountFilter) {
        amountFilter.addEventListener("change", applyTicketFilters);
    }

    if (minPriceFilter) {
        minPriceFilter.addEventListener("input", () => {
            clampPriceRange(minPriceFilter);
            updatePriceLabels();
            applyTicketFilters();
        });
    }

    if (maxPriceFilter) {
        maxPriceFilter.addEventListener("input", () => {
            clampPriceRange(maxPriceFilter);
            updatePriceLabels();
            applyTicketFilters();
        });
    }

    if (categoryFilterSelect) {
        categoryFilterSelect.addEventListener("change", applyTicketFilters);
    }

    if (ticketTypeFilterSelect) {
        ticketTypeFilterSelect.addEventListener("change", applyTicketFilters);
    }

    perksFilterCheckboxes.forEach((checkbox) => {
        checkbox.addEventListener("change", applyTicketFilters);
    });

    if (sortPriceToggle) {
        sortPriceToggle.addEventListener("click", () => {
            const currentDirection =
                sortPriceToggle.getAttribute("data-sort-direction") || "asc";
            const nextDirection = currentDirection === "asc" ? "desc" : "asc";

            sortPriceToggle.setAttribute("data-sort-direction", nextDirection);
            sortRowsByPrice(nextDirection);
            applyTicketFilters();
        });
    }

    updatePriceLabels();
    applyTicketFilters();
    updateCartUI();

    const svgObject = document.getElementById("stadium-svg");
    const tooltip = document.getElementById("map-tooltip");

    if (svgObject) {
        svgObject.addEventListener("load", () => {
            const svgDoc = svgObject.contentDocument;
            if (!svgDoc) {
                return;
            }

            const interactivePaths = svgDoc.querySelectorAll(
                '[id^="section-"], [id^="cat"], path.interactive, polygon.interactive'
            );

            interactivePaths.forEach((path) => {
                path.style.cursor = "pointer";
                path.style.transition = "all 0.3s ease";

                path.addEventListener("mouseenter", () => {
                    const sectionId = normalize(path.id);
                    const linkedRows = ticketRows.filter((row) =>
                        rowMatchesSection(row, sectionId)
                    );

                    setMapLinkedRows(linkedRows);

                    path.style.opacity = "0.62";
                    path.style.stroke = "#F97316";
                    path.style.strokeWidth = "2.5";

                    if (!tooltip) {
                        return;
                    }

                    const sectionName =
                        path.getAttribute("data-name") ||
                        (path.id ? path.id.replace(/[-_]/g, " ") : "Section");

                    tooltip.querySelector(".tooltip-text").textContent =
                        sectionName;
                    tooltip.classList.remove("hidden", "opacity-0");

                    const rect = path.getBoundingClientRect();
                    const svgRect = svgObject.getBoundingClientRect();

                    tooltip.style.left = `${
                        rect.left - svgRect.left + rect.width / 2
                    }px`;
                    tooltip.style.top = `${rect.top - svgRect.top - 10}px`;
                });

                path.addEventListener("mouseleave", () => {
                    path.style.opacity = "1";
                    path.style.stroke = "";
                    path.style.strokeWidth = "";
                    clearMapLinkedRows();

                    if (!tooltip) {
                        return;
                    }

                    tooltip.classList.add("opacity-0");
                    setTimeout(() => tooltip.classList.add("hidden"), 200);
                });

                path.addEventListener("click", () => {
                    const sectionId = normalize(path.id);

                    ticketRows.forEach((row) => {
                        if (rowMatchesSection(row, sectionId)) {
                            row.scrollIntoView({
                                behavior: "smooth",
                                block: "center",
                            });
                            row.classList.add("ring-2", "ring-[#5E45B0]");
                            setTimeout(() => {
                                row.classList.remove(
                                    "ring-2",
                                    "ring-[#5E45B0]"
                                );
                            }, 1200);
                        }
                    });
                });
            });

            ticketRows.forEach((row) => {
                row.addEventListener("mouseenter", () => {
                    const sectionIds = getRowSectionIds(row);

                    interactivePaths.forEach((path) => {
                        if (sectionIds.includes(normalize(path.id))) {
                            path.style.opacity = "0.55";
                            path.style.stroke = "#5E45B0";
                            path.style.strokeWidth = "2";
                        }
                    });
                });

                row.addEventListener("mouseleave", () => {
                    interactivePaths.forEach((path) => {
                        path.style.opacity = "1";
                        path.style.stroke = "";
                        path.style.strokeWidth = "";
                    });
                });
            });
        });
    }
});
