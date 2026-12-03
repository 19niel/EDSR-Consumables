document.addEventListener("DOMContentLoaded", function () {
    const branchSelect = document.getElementById("branch1");
    const regionSelect = document.getElementById("region1");

    // Company business rules lookup table
    const branchToRegionMap = {
        // MM
        'MM': 'MM',
        // CALABARZON
        'CAV': 'CALABARZON',
        'LAG': 'CALABARZON',
        'BAT': 'CALABARZON',
        'NAG': 'CALABARZON',
        // North Luzon
        'ANG': 'LUZON',
        'CAB': 'LUZON',
        'LAU': 'LUZON',
        'SUB': 'LUZON',
        // Visayas
        'CEB': 'VISAYAS',
        'BAC': 'VISAYAS',
        'DUM': 'VISAYAS',
        'ILO': 'VISAYAS',
        'TAC': 'VISAYAS',
        // Mindanao
        'CDO': 'MINDANAO',
        'DAV': 'MINDANAO',
        'GEN': 'MINDANAO',
        'ZAM': 'MINDANAO'
    };

    if (branchSelect && regionSelect) {
        branchSelect.addEventListener("change", function () {
            const selectedBranch = this.value;
            if (branchToRegionMap[selectedBranch]) {
                regionSelect.value = branchToRegionMap[selectedBranch];
            }
        });
    }
});