$(document).ready(function () {
    const $modal = $('#transferServerModal');

    $('#pNodeId').select2({
        placeholder: 'Choisis un nœud',
        dropdownParent: $modal,
    }).change();

    $('#pAllocation').select2({
        placeholder: 'Choisis l’adresse principale',
        dropdownParent: $modal,
    });

    $('#pAllocationAdditional').select2({
        placeholder: 'Choisis des adresses supplémentaires',
        dropdownParent: $modal,
    });
});

$('#pNodeId').on('change', function () {
    let currentNode = $(this).val();
    const $modal = $('#transferServerModal');

    $.each(Pterodactyl.nodeData, function (i, v) {
        if (v.id == currentNode) {
            $('#pAllocation').html('').select2({
                data: v.allocations,
                placeholder: 'Choisis l’adresse principale',
                dropdownParent: $modal,
            });

            updateAdditionalAllocations();
        }
    });
});

$('#pAllocation').on('change', function () {
    updateAdditionalAllocations();
});

function updateAdditionalAllocations() {
    let currentAllocation = $('#pAllocation').val();
    let currentNode = $('#pNodeId').val();
    const $modal = $('#transferServerModal');

    $.each(Pterodactyl.nodeData, function (i, v) {
        if (v.id == currentNode) {
            let allocations = [];

            for (let i = 0; i < v.allocations.length; i++) {
                const allocation = v.allocations[i];

                if (allocation.id != currentAllocation) {
                    allocations.push(allocation);
                }
            }

            $('#pAllocationAdditional').html('').select2({
                data: allocations,
                placeholder: 'Choisis des adresses supplémentaires',
                dropdownParent: $modal,
            });
        }
    });
}
