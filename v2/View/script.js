
const API_URL = "../api/api.php";

const form = document.getElementById("genreForm");
const submitBtn = document.getElementById("submitBtn");
const genresTable = document.getElementById("genresTable");
const toast = document.getElementById("toast");

// Afficher une notification
function showToast(message, type = "success") {
    toast.textContent = message;

    toast.className = `fixed top-5 right-5 px-5 py-3 rounded-lg text-white shadow-lg ${
        type === "success" ? "bg-green-600" : "bg-red-600"
    }`;

    setTimeout(() => {
        toast.classList.add("hidden");
    }, 3000);
}

// Récupérer et afficher les genres
async function loadGenres() {
    try {
        const response = await fetch(API_URL);
        const result = await response.json();

        if (!result.success) {
            throw new Error("Impossible de récupérer les genres.");
        }

        genresTable.innerHTML = "";

        result.data.forEach(genre => {
            genresTable.innerHTML += `
                <tr>
                    <td class="p-3 border">${genre.id}</td>
                    <td class="p-3 border">${escapeHTML(genre.nom)}</td>
                    <td class="p-3 border">${escapeHTML(genre.description)}</td>
                </tr>
            `;
        });

        if (result.data.length === 0) {
            genresTable.innerHTML = `
                <tr>
                    <td colspan="3" class="p-4 text-center text-gray-500">
                        Aucun genre trouvé.
                    </td>
                </tr>
            `;
        }

    } catch (error) {
        showToast(error.message, "error");
    }
}

// Éviter d'interpréter les données comme du HTML
function escapeHTML(value) {
    const element = document.createElement("span");
    element.textContent = value;
    return element.innerHTML;
}

// Ajouter un genre
form.addEventListener("submit", async (event) => {
    event.preventDefault();

    submitBtn.disabled = true;
    submitBtn.textContent = "Ajout en cours...";

    const data = {
        nom: document.getElementById("nom").value.trim(),
        description: document.getElementById("description").value.trim()
    };

    try {
        const response = await fetch(API_URL, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Erreur lors de l'ajout.");
        }

        form.reset();

        showToast(result.message, "success");

        await loadGenres();

    } catch (error) {
        showToast(error.message, "error");

    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = "Ajouter";
    }
});

// Charger les genres au démarrage
loadGenres();
