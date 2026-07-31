jQuery(document).ready(function($) {
	// Single page tabs handler
	$(document).on('click', '.pbm-tab-btn', function(e) {
		e.preventDefault();
		var button = $(this);
		var tabId = button.attr('data-tab');
		var container = button.closest('.pbm-tabs-container');

		container.find('.pbm-tab-btn').removeClass('active');
		button.addClass('active');

		container.find('.pbm-tab-pane').removeClass('active');
		$('#' + tabId).addClass('active');
	});
});
