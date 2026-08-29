let activeTextId = null;
let activeProgressId = null;
let activeCurrentAmount = 0;
let activeTargetAmount = 0;

function donateToProject(textId, progressId, currentAmount, targetAmount) {
    activeTextId = textId;
    activeProgressId = progressId;
    activeCurrentAmount = currentAmount;
    activeTargetAmount = targetAmount;

    document.getElementById("donation-modal").style.display = "flex";
}

function closeModal() {
    document.getElementById("donation-modal").style.display = "none";
    document.getElementById("modal-amount-input").value = "";
}

function confirmDonation() {
    let inputField = document.getElementById("modal-amount-input");
    let inputAmount = parseFloat(inputField.value);

    if (inputAmount && inputAmount > 0) {
        let updatedAmount = activeCurrentAmount + inputAmount;

        let newPercentage = (updatedAmount / activeTargetAmount) * 100;
        if (newPercentage > 100) newPercentage = 100;

        document.getElementById(activeTextId).innerText = `تم جمع: ${updatedAmount.toLocaleString()} جنيه (${Math.round(newPercentage)}%)`;
        document.getElementById(activeProgressId).style.width = `${newPercentage}%`;

        closeModal();
        alert("شكراً لدعمك! تم تحديث تمويل المشروع بنجاح.");
    } else {
        alert("يرجى إدخال مبلغ صحيح أكبر من 0.");
    }
}
