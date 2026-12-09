function openAddModal() {
    document.getElementById("addModal").style.display = "flex";
}

function closeAddModal() {
    document.getElementById("addModal").style.display = "none";
}

function openEditModal(button) {
    const row = button.parentElement.parentElement;
    const cells = row.getElementsByTagName("td");

    document.getElementById("edit_nim").value = cells[0].textContent;
    document.getElementById("edit_nama").value = cells[1].textContent;
    document.getElementById("edit_prodi").value = cells[2].textContent;
    document.getElementById("edit_tahun").value = cells[3].textContent;

    document.getElementById("editModal").style.display = "flex";
}

function closeEditModal() {
    document.getElementById("editModal").style.display = "none";
}
