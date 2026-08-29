function donateToProject(textId, progressId, currentAmount, targetAmount) {
    let inputAmount = prompt("أدخل المبلغ الذي ترغب في الدعم به (بالجنيه):")

    if (inputAmount && !isNaN(inputAmount)) {
        let updatedAmount = currentAmount + parseFloat(inputAmount);
        let newPercentage = (updatedAmount / targetAmount) * 100;
        if (newPercentage > 100) newPercentage = 100;

        document.getElementById(textId).innerText = `تم جمع: ${updatedAmount.toLocaleString()} جنيه (${Math.round(newPercentage)}%)`;
        document.getElementById(progressId).style.width = `${newPercentage}%`;

        alert("شكراً لدعمك! تم تحديث تمويل المشروع بنجاح.");
    }
}
