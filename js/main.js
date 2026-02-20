(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner(0);


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.navbar').addClass('sticky-top shadow-sm');
        } else {
            $('.navbar').removeClass('sticky-top shadow-sm');
        }
    });

    
   // Back to top button
   $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    }); 

    // Détecter si on est sur desktop ou mobile
    function isDesktop() {
        return $(window).width() >= 992;
    }
    
    // Variables globales pour les menus
    var collectionsMenu, destinationsMenu;
    var collectionsTrigger, destinationsTrigger;
    var collectionsMenuOpenedByClick = false;
    var destinationsMenuOpenedByClick = false;
    
    // Fonction pour positionner un menu (desktop uniquement)
    function positionMenu(menu, trigger) {
        if (!isDesktop() || !menu.length || !trigger.length) return;
        
        var offset = trigger.offset();
        if (!offset) return;
        
        var triggerWidth = trigger.outerWidth();
        var triggerLeft = offset.left;
        var menuWidth = menu.outerWidth() || 1200;
                    var windowWidth = $(window).width();
                    var scrollTop = $(window).scrollTop();
                    
        // Centrer le menu par rapport au trigger
        var left = triggerLeft + (triggerWidth / 2) - (menuWidth / 2);
                    
                    // Ajuster si le menu dépasse à droite
        if (left + menuWidth > windowWidth - 20) {
            left = windowWidth - menuWidth - 20;
                    }
                    
                    // Ajuster si le menu dépasse à gauche
                    if (left < 20) {
                        left = 20;
                    }
                    
        // Position verticale : juste en dessous du trigger
        var top = offset.top + trigger.outerHeight() + 10 - scrollTop;
                    
        menu.css({
                        'position': 'fixed',
                        'top': top + 'px',
                        'left': left + 'px',
            'z-index': '99999',
            'transform': 'none'
        });
    }
    
    // Fonction pour initialiser les menus
    function initMenus() {
        // Sur mobile, ne pas initialiser les menus
        if (!isDesktop()) {
            return;
        }
        
        collectionsMenu = $('#collectionsMegaMenu');
        destinationsMenu = $('#destinationsMegaMenu');
        collectionsTrigger = $('.collections-dropdown');
        destinationsTrigger = $('.destinations-dropdown');
        
        if (!collectionsMenu.length || !destinationsMenu.length) {
            setTimeout(initMenus, 100);
            return;
        }
        
        // Désactiver Bootstrap sur les menus
        collectionsMenu.removeClass('dropdown-menu');
        destinationsMenu.removeClass('dropdown-menu');
        
        // COLLECTIONS - Click
        $('#collectionsDropdown').off('click.menu').on('click.menu', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            // Fermer Destinations
            destinationsMenu.removeClass('show');
            destinationsMenuOpenedByClick = false;
            
            // Toggle Collections
            if (collectionsMenu.hasClass('show') && collectionsMenuOpenedByClick) {
                // Si le menu est ouvert et fixé par clic, le fermer
                collectionsMenu.removeClass('show');
                collectionsMenuOpenedByClick = false;
            } else {
                // Ouvrir le menu et le fixer
                if (isDesktop()) {
                    positionMenu(collectionsMenu, collectionsTrigger);
                }
                collectionsMenu.addClass('show');
                collectionsMenuOpenedByClick = true;
            }
            
            return false;
        });
        
        // DESTINATIONS - Click
        $('#destinationsDropdown').off('click.menu').on('click.menu', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
            // Fermer Collections
            collectionsMenu.removeClass('show');
                        collectionsMenuOpenedByClick = false;
            
            // Toggle Destinations
            if (destinationsMenu.hasClass('show') && destinationsMenuOpenedByClick) {
                // Si le menu est ouvert et fixé par clic, le fermer
                destinationsMenu.removeClass('show');
                destinationsMenuOpenedByClick = false;
            } else {
                // Ouvrir le menu et le fixer
                if (isDesktop()) {
                    positionMenu(destinationsMenu, destinationsTrigger);
                }
                destinationsMenu.addClass('show');
                destinationsMenuOpenedByClick = true;
            }
                
                return false;
            });
            
        // Desktop - Hover (seulement si le menu n'est pas fixé par clic)
        if (isDesktop()) {
            collectionsTrigger.off('mouseenter.menu mouseleave.menu').on('mouseenter.menu', function() {
                if (!collectionsMenuOpenedByClick) {
                    destinationsMenu.removeClass('show');
                    destinationsMenuOpenedByClick = false;
                    positionMenu(collectionsMenu, collectionsTrigger);
                    collectionsMenu.addClass('show');
                }
            }).on('mouseleave.menu', function() {
                if (!collectionsMenuOpenedByClick) {
                    collectionsMenu.removeClass('show');
                }
            });
            
            destinationsTrigger.off('mouseenter.menu mouseleave.menu').on('mouseenter.menu', function() {
                if (!destinationsMenuOpenedByClick) {
                    collectionsMenu.removeClass('show');
                    collectionsMenuOpenedByClick = false;
                    positionMenu(destinationsMenu, destinationsTrigger);
                    destinationsMenu.addClass('show');
                }
            }).on('mouseleave.menu', function() {
                if (!destinationsMenuOpenedByClick) {
                    destinationsMenu.removeClass('show');
                }
            });
            
            // Garder ouvert au survol du menu (seulement si pas fixé par clic)
            collectionsMenu.off('mouseenter.menu mouseleave.menu').on('mouseenter.menu', function() {
                if (!collectionsMenuOpenedByClick) {
                    collectionsMenu.addClass('show');
                }
            }).on('mouseleave.menu', function() {
                if (!collectionsMenuOpenedByClick) {
                    collectionsMenu.removeClass('show');
                }
            });
            
            destinationsMenu.off('mouseenter.menu mouseleave.menu').on('mouseenter.menu', function() {
                if (!destinationsMenuOpenedByClick) {
                    destinationsMenu.addClass('show');
                }
            }).on('mouseleave.menu', function() {
                if (!destinationsMenuOpenedByClick) {
                    destinationsMenu.removeClass('show');
                }
            });
        }
        
        // Fermer en cliquant ailleurs
        $(document).off('click.menuOutside').on('click.menuOutside', function(e) {
            if (!$(e.target).closest('.collections-dropdown, .destinations-dropdown, .mega-menu').length) {
                collectionsMenu.removeClass('show');
                destinationsMenu.removeClass('show');
                collectionsMenuOpenedByClick = false;
                destinationsMenuOpenedByClick = false;
            }
        });
        
        // Gestion du survol des collections (desktop)
        if (isDesktop()) {
            $('.collection-item').off('mouseenter.menu').on('mouseenter.menu', function() {
                var slug = $(this).data('collection');
                $('.collection-details').hide();
                $('.collection-image').hide();
                $('.collection-details[data-collection="' + slug + '"]').show();
                $('.collection-image[data-collection="' + slug + '"]').show();
                $('.collections-placeholder').hide();
                $('.collection-image-placeholder').hide();
            });
            
            $('.continent-item').off('mouseenter.menu').on('mouseenter.menu', function() {
                var continent = $(this).data('continent');
                $('.countries-list').hide();
                $('.countries-list[data-continent="' + continent + '"]').show();
                $('.countries-placeholder').hide();
            });
        }
        
        // Repositionner au scroll (desktop)
        $(window).off('scroll.menu resize.menu').on('scroll.menu resize.menu', function() {
            if (isDesktop()) {
                if (collectionsMenu.hasClass('show')) {
                    positionMenu(collectionsMenu, collectionsTrigger);
                }
                if (destinationsMenu.hasClass('show')) {
                    positionMenu(destinationsMenu, destinationsTrigger);
                }
                    }
                });
            }
            
    // Fermer le menu utilisateur quand on ouvre le menu hamburger et vice versa
    $(document).ready(function() {
        $('#navbarCollapse').on('show.bs.collapse', function () {
            var userMenu = bootstrap.Collapse.getInstance(document.getElementById('userMenuCollapse'));
            if (userMenu) {
                userMenu.hide();
            }
        });
        
        $('#userMenuCollapse').on('show.bs.collapse', function () {
            var navMenu = bootstrap.Collapse.getInstance(document.getElementById('navbarCollapse'));
            if (navMenu) {
                navMenu.hide();
            }
        });
        
        // Sur mobile, fermer tous les mega menus quand le menu hamburger se ferme
        $('#navbarCollapse').on('hide.bs.collapse', function () {
            if (!isDesktop()) {
                $('.mega-menu').removeClass('show');
                collectionsMenuOpenedByClick = false;
                destinationsMenuOpenedByClick = false;
            }
        });
        
        // Initialiser les menus
        initMenus();
        
        // Réinitialiser au redimensionnement
        $(window).on('resize', function() {
            if (isDesktop()) {
                initMenus();
            } else {
                // Sur mobile, fermer tous les menus
                $('#collectionsMegaMenu, #destinationsMegaMenu').removeClass('show');
                collectionsMenuOpenedByClick = false;
                destinationsMenuOpenedByClick = false;
            }
        });
    });
    
    // Réinitialiser au chargement complet
    $(window).on('load', function() {
        setTimeout(initMenus, 200);
    });

})(jQuery);
