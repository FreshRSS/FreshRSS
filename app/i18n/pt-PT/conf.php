<?php

/******************************************************************************
 * Each entry of that file can be associated with a comment to indicate its   *
 * state. When there is no comment, it means the entry is fully translated.   *
 * The recognized comments are (comment matching is case-insensitive):        *
 *   + TODO: the entry has never been translated.                             *
 *   + DIRTY: the entry has been translated but needs to be updated.          *
 *   + IGNORE: the entry does not need to be translated.                      *
 * When a comment is not recognized, it is discarded.                         *
 ******************************************************************************/

return array(
	'archiving' => array(
		'_' => 'Arquivar',
		'exception' => 'Regras de exceção da limpeza',
		'help' => 'Mais opções estão disponíveis nas configurações individuais do feed',
		'keep_favourites' => 'Nunca apagar os favoritos',
		'keep_labels' => 'Nunca apagar tags',
		'keep_max' => 'Número máximo de artigos para manter no feed',
		'keep_min_by_feed' => 'Número mínimo de artigos para manter no feed',
		'keep_period' => 'Idade máxima dos artigos a serem mantidos',
		'keep_unreads' => 'Nunca apagar os não lidos',
		'maintenance' => 'Manutenção',
		'optimize' => 'Otimizar base de dados',
		'optimize_help' => 'Faça ocasionalmente para reduzir o tamanho da base de dados',
		'policy' => 'Política de limpeza',
		'policy_warning' => 'Se nenhuma política de limpeza for selecionada, todos os artigos serão mantidos.',
		'purge_now' => 'Limpar agora',
		'title' => 'Arquivar',
		'ttl' => 'Não atualizar automaticamente com mais frequência do que',
	),
	'display' => array(
		'_' => 'Exibição',
		'article' => array(
			'authors_date' => array(
				'_' => 'Autores e Data',
				'both' => 'No cabeçalho e rodapé',
				'footer' => 'No rodapé',
				'header' => 'No cabeçalho',
				'none' => 'Nenhum',
			),
			'feed_name' => array(
				'above_title' => 'Acima do título/etiqueta',
				'none' => 'Nenhum',
				'with_authors' => 'Com autores e data',
			),
			'feed_title' => 'Título do feed',
			'icons' => array(
				'_' => 'Posição dos ícones dos artigos<br /><small>(Apenas na vista de leitura)</small>',
				'above_title' => 'Acima do título',
				'with_authors' => 'Na linha de autores e data',
			),
			'tags' => array(
				'_' => 'Tag',
				'both' => 'No cabeçalho e rodapé',
				'footer' => 'No rodapé',
				'header' => 'No cabeçalho',
				'none' => 'Nenhum',
			),
			'tags_max' => array(
				'_' => 'Número máximo de tags exibidas',
				'help' => '0 significa: mostrar todas as tags e não as esconder',
			),
		),
		'darkMode' => array(
			'_' => 'Modo escuro automático',
			'auto' => 'Automático',
			'help' => 'Apenas para temas compatíveis',
			'no' => 'Não',
		),
		'date_format' => array(
			'_' => 'Date format',	// TODO
			'help' => 'An <a href="https://unicode-org.github.io/icu/userguide/format_parse/datetime/#date-field-symbol-table" target="_blank">ICU pattern</a> such as <kbd>yyyy-MM-dd HH:mm</kbd>, or leave blank for the default of the language. Requires the PHP <code>intl</code> extension.',	// TODO
		),
		'display_enclosures' => 'Mostrar anexos',
		'headline' => array(
			'articles_header_footer' => 'Artigos: cabeçalho/rodapé',
		),
		'icon' => array(
			'bottom_line' => 'Linha inferior',
			'display_authors' => 'Autores',
			'entry' => 'Ícones de artigos',
			'publication_date' => 'Data da publicação',
			'related_tags' => 'Tags relacionadas',
			'sharing' => 'Partilhar',
			'summary' => 'Sumário',
			'top_line' => 'Linha superior',
		),
		'language' => 'Idioma',
		'notif_html5' => array(
			'seconds' => 'segundos (0 significa sem tempo limite)',
			'timeout' => 'Tempo limite da notificação HTML5',
		),
		'show_nav_buttons' => 'Mostrar botões de navegação',
		'show_title_unread' => 'Mostrar número de artigos não lidos no título',
		'show_unread_count' => array(
			'_' => 'Mostrar contagem de não lidos na barra lateral',
			'all' => 'Para todas as categorias e feeds',
			'important' => 'Apenas para feeds importantes',
			'important_locked' => 'Os feeds importantes mostram sempre a sua contagem de não lidos.',
			'none' => 'Nunca',
		),
		'sidebar_hidden_by_default' => 'Ocultar barra lateral por predefinição',
		'theme' => array(
			'_' => 'Tema',
			'deprecated' => array(
				'_' => 'Descontinuado',
				'description' => 'Este tema não é suportado e não estará disponível em <a href="https://freshrss.github.io/FreshRSS/en/users/05_Configuration.html#theme" target="_blank">uma versão futura do FreshRSS</a>',
			),
			'description' => array(
				'alternative_dark' => 'Save my eyes!!!',	// TODO
				'ansum' => 'Sandy theme',	// TODO
				'atelier' => 'Modern light and dark theme in neutral colors',	// TODO
				'dark' => 'The dark side of the “Origine” theme with low contrast colors.',	// TODO
				'dark_pink' => 'Nice dawk pink theme. &gt;_&lt; UwU',	// TODO
				'flat' => 'Flat theme for FreshRSS',	// TODO
				'mapco' => 'Theme for FreshRSS',	// TODO
				'nord' => 'A simple theme based on Nord’s color scheme',	// TODO
				'origine' => 'The default theme for FreshRSS',	// TODO
				'origine_compact' => 'A theme that tries to use the screen size more efficiently, based on Origine',	// TODO
				'pafat' => 'A theme for FreshRSS',	// TODO
				'reed' => 'Calm, warm theme with automatic dark mode',	// TODO
				'reed_compact' => 'Reed with one-line article rows',	// TODO
				'swage' => 'A Fresh take on the interface, inspired by the Flat Theme.',	// TODO
			),
		),
		'theme_not_available' => 'O tema “%s” não está disponível. Por favor, escolha outro tema.',
		'thumbnail' => array(
			'label' => 'Miniatura',
			'landscape' => 'Modo paisagem',
			'none' => 'Nenhum',
			'portrait' => 'Modo retrato',
			'square' => 'Modo quadrado',
		),
		'timezone' => 'Fuso horário',
		'title' => 'Exibição',
		'website' => array(
			'full' => 'Ícone e nome',
			'icon' => 'Apenas ícone',
			'label' => 'Site',
			'name' => 'Apenas nome',
			'none' => 'Nenhum',
		),
		'width' => array(
			'content' => 'Largura do conteúdo',
			'large' => 'Largo',
			'medium' => 'Médio',
			'no_limit' => 'Sem limite',
			'thin' => 'Estreito',
		),
	),
	'logs' => array(
		'loglist' => array(
			'level' => 'Nível de registo',
			'message' => 'Mensagem de registo',
			'timestamp' => 'Data e hora',
		),
		'pagination' => array(
			'first' => 'Primeiro',
			'last' => 'Último',
			'next' => 'Seguinte',
			'previous' => 'Anterior',
		),
	),
	'mark_read_button' => array(
		'_' => 'Botão “Marcar tudo como lido”',
		'big' => 'Grande',
		'none' => 'Nenhum',
		'small' => 'Pequeno',
	),
	'notification' => array(
		'html5_enable_notif' => 'Ativar notificações',
	),
	'notification_timeout' => array(
		'bad' => array(
			'label' => 'Mostrar faixa de aviso',
			'seconds' => 'segundos (pelo menos 1)',
		),
		'good' => array(
			'label' => 'Mostrar faixa de confirmação',
			'seconds' => 'segundos (0 significa não mostrar)',
		),
	),
	'privacy' => array(
		'_' => 'Privacidade',
		'retrieve_extension_list' => 'Obter lista de extensões',
		'send_referrer_allowlist' => 'Sites autorizados a ver o endereço do seu servidor (%s)',
	),
	'profile' => array(
		'_' => 'Gestão de perfil',
		'api' => array(
			'_' => 'Administração da API',
			'api_not_set' => 'Palavra-passe da API não definida',
			'api_set' => 'Palavra-passe da API definida',
			'check_link' => 'Verificar o estado da API através de: <kbd><a href="../api/" target="_blank">%s</a></kbd>',
			'disabled' => 'O acesso à API está desativado.',
			'documentation_link' => 'Consulte a <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target="_blank">documentação e a lista de aplicações conhecidas</a>',
			'help' => 'Consulte a <a href="https://freshrss.github.io/FreshRSS/en/users/06_Mobile_access.html#access-via-mobile-app" target=_blank>documentação</a>',
			'security_warning' => 'Utilize HTTPS. A palavra-passe da API é transmitida em texto simples e pode aparecer nos registos do servidor se enviada via GET.',
		),
		'change_password' => 'Alterar palavra-passe',
		'confirm_new_password' => 'Confirmar nova palavra-passe',
		'current_password' => 'Palavra-passe atual<br /><small>(para o método de início de sessão por formulário web)</small>',
		'delete' => array(
			'_' => 'Remover conta',
			'warn' => 'A conta e todos os dados relacionados serão removidos.',
		),
		'email' => 'Endereço de email',
		'new_password' => 'Nova palavra-passe',
		'password_api' => 'Palavra-passe da API<br /><small>(p. ex., para aplicações móveis)</small>',
		'password_format' => 'Pelo menos 7 caracteres',
		'title' => 'Perfil',
	),
	'query' => array(
		'_' => 'Consultas do utilizador',
		'create' => 'Criar nova consulta de utilizador',
		'deprecated' => 'Esta consulta não é válida. A categoria ou feed relacionado foi apagado.',
		'description' => 'Descrição',
		'filter' => array(
			'_' => 'Filtro aplicado:',
			'categories' => 'Mostrar por categoria',
			'feeds' => 'Mostrar por feed',
			'include_article_tags_label' => 'Incluir tags de artigos dos feeds',
			'include_user_labels_label' => 'Incluir rótulos de utilizador, com o prefixo:',
			'order' => 'Ordenar por',
			'search' => 'Expressão',
			'shareOpml' => 'Ativar a partilha por OPML de categorias e feeds correspondentes',
			'shareRss' => 'Ativar a partilha por HTML e RSS',
			'state' => 'Estado',
			'tags' => 'Mostrar por tag',
			'type' => 'Tipo',
		),
		'get_A' => 'Mostrar todos os feeds, incluindo os mostrados na sua categoria',
		'get_Z' => 'Mostrar todos os feeds, incluindo os arquivados',
		'get_all' => 'Mostrar todos os artigos',
		'get_all_labels' => 'Mostrar artigos com qualquer rótulo',
		'get_category' => 'Visualizar categoria “%s”',
		'get_favorite' => 'Visualizar artigos favoritos',
		'get_feed' => 'Visualizar feed “%s”',
		'get_important' => 'Mostrar artigos de feeds importantes',
		'get_label' => 'Mostrar artigos com o rótulo “%s”',
		'help' => 'Consulte a <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">documentação para consultas de utilizador e partilhas por HTML / RSS / OPML</a>.',
		'image_url' => 'URL da imagem',
		'name' => 'Nome',
		'no_filter' => 'Sem filtro',
		'no_queries' => array(
			'_' => 'Ainda não existem consultas de utilizador guardadas.',
			'help' => 'Consulte a <a href="https://freshrss.github.io/FreshRSS/en/users/user_queries.html" target="_blank">documentação</a>',
		),
		'number' => 'Consulta n.º %d',
		'order_asc' => 'Mostrar artigos mais antigos primeiro',
		'order_desc' => 'Mostrar artigos mais novos primeiro',
		'search' => 'Pesquisa por “%s”',
		'share' => array(
			'_' => 'Partilhar esta consulta por link',
			'disabled' => array(
				'_' => 'desativado',
				'title' => 'Partilha',
			),
			'greader' => 'Link partilhável para o JSON do GReader',
			'help' => 'Forneça este link se quiser partilhar esta consulta com alguém',
			'html' => 'Link partilhável para a página HTML',
			'opml' => 'Link partilhável para a lista de feeds OPML',
			'rss' => 'Link partilhável para o feed RSS',
		),
		'state_all' => 'Mostrar todos os artigos',
		'state_favorite' => 'Mostrar artigos favoritos',
		'state_not_favorite' => 'Mostrar artigos que não são favoritos',
		'state_read' => 'Mostrar artigos lidos',
		'state_read_favorite' => 'Mostrar artigos favoritos lidos',
		'state_read_not_favorite' => 'Mostrar artigos que não são favoritos lidos',
		'state_unread' => 'Mostrar artigos não lidos',
		'state_unread_favorite' => 'Mostrar artigos favoritos não lidos',
		'state_unread_not_favorite' => 'Mostrar artigos que não são favoritos não lidos',
		'title' => 'Consultas de utilizador',
	),
	'reading' => array(
		'_' => 'Leitura',
		'after_onread' => 'Depois de “marcar tudo como lido”,',
		'always_show_favorites' => 'Mostrar sempre os artigos favoritos por predefinição',
		'apply_to_individual_feed' => 'Aplicar aos feeds individualmente',
		'articles_per_page' => 'Número de artigos por página',
		'auto_load_more' => 'Carregar mais artigos no fundo da página',
		'auto_remove_article' => 'Ocultar artigos após a leitura',
		'confirm_enabled' => 'Mostrar uma caixa de diálogo de confirmação ao acionar “marcar tudo como lido”',
		'display_articles_unfolded' => 'Mostrar artigos expandidos por predefinição',
		'display_categories_unfolded' => 'Categorias expandidas',
		'headline' => array(
			'articles' => 'Artigos: Expandir/Recolher',
			'categories' => 'Navegação à esquerda: Categoria',
			'mark_as_read' => 'Marcar artigo como lido',
			'misc' => 'Diversos',
			'view' => 'Visualização',
		),
		'hide_read_feeds' => 'Ocultar categorias e feeds sem artigos não lidos (não funciona com a configuração “Mostrar todos os artigos”)',
		'img_with_lazyload' => 'Utilizar o modo <em>lazy load</em> para carregar as imagens',
		'jump_next' => 'Ir para o próximo não lido',
		'mark_updated_article_unread' => 'Marcar artigos atualizados como não lidos',
		'number_divided_when_reader' => 'Dividido por 2 no modo de leitura.',
		'read' => array(
			'article_open_on_website' => 'quando o artigo é aberto no site original',
			'article_viewed' => 'quando o artigo é visualizado',
			'focus' => 'quando focado (exceto feeds importantes)',
			'keep_max_n_unread' => 'Número máximo de artigos a manter como não lidos',
			'scroll' => 'enquanto faz scroll (exceto feeds importantes)',
			'upon_gone' => 'quando já não estiver no feed de notícias principal',
			'upon_reception' => 'ao receber um artigo',
			'when' => 'Marcar artigo como lido…',
			'when_same_guid_in_category' => 'se já existir um GUID idêntico nos <i>n</i> artigos mais recentes da categoria',
			'when_same_title_in_category' => 'se já existir um título idêntico nos <i>n</i> artigos mais recentes da categoria',
			'when_same_title_in_feed' => 'se um título idêntico já existir nos <i>n</i> artigos mais recentes do feed',
		),
		'show' => array(
			'_' => 'Artigos a mostrar',
			'active_category' => 'Categoria ativa',
			'adaptive' => 'Mostrar não lidos se existirem, caso contrário mostrar todos os artigos',
			'all_articles' => 'Mostrar todos os artigos',
			'all_categories' => 'Mostrar todas as categorias',
			'no_category' => 'Sem categoria',
			'remember_categories' => 'lembrar categorias abertas',
			'unread' => 'Mostrar apenas não lidos',
			'unread_or_favorite' => 'Mostrar não lidos e favoritos',
		),
		'show_fav_unread_help' => 'Aplicar também nas tags',
		'sides_close_article' => 'Clicar fora da área de texto do artigo fecha-o',
		'star' => array(
			'when' => 'Marcar um artigo como favorito…',
		),
		'sticky_post' => 'Colocar o artigo no topo quando aberto',
		'sticky_sort' => 'Manter a ordenação manual durante a navegação',
		'sticky_sort_help' => 'Determina se a última ordenação manual é mantida ativa ou se cada categoria ou fonte utiliza sempre a sua própria configuração predefinida ou global.',
		'title' => 'Leitura',
		'title_opens_website' => 'Clicar no título do artigo abre-o no site original',
		'view' => array(
			'default' => 'Visualização predefinida',
			'global' => 'Visualização global',
			'normal' => 'Visualização normal',
			'reader' => 'Visualização de leitura',
		),
	),
	'sharing' => array(
		'_' => 'Partilha',
		'add' => 'Adicionar um método de partilha',
		'bluesky' => 'Bluesky',	// IGNORE
		'deprecated' => 'Este serviço está obsoleto e será removido do FreshRSS <a href="https://freshrss.github.io/FreshRSS/en/users/08_sharing_services.html" title="Abra este documento para mais informações" target="_blank">em versões futuras</a>.',
		'diaspora' => 'Diaspora*',	// IGNORE
		'email' => 'Email',	// IGNORE
		'facebook' => 'Facebook',	// IGNORE
		'more_information' => 'Mais informação',
		'print' => 'Imprimir',
		'raindrop' => 'Raindrop.io',	// IGNORE
		'remove' => 'Remover método de partilha',
		'shaarli' => 'Shaarli',	// IGNORE
		'share_name' => 'Nome de visualização para partilhar',
		'share_url' => 'URL utilizado para partilha',
		'title' => 'Partilhar',
		'twitter' => 'X (Twitter)',	// IGNORE
		'wallabag' => 'wallabag',	// IGNORE
	),
	'shortcut' => array(
		'_' => 'Atalhos',
		'article_action' => 'Ações no artigo',
		'auto_share' => 'Partilhar',
		'auto_share_help' => 'Se houver apenas um modo de partilha, este é utilizado. Caso contrário, serão acessíveis pelo seu número.',
		'close_menus' => 'Fechar menus',
		'collapse_article' => 'Recolher',
		'first_article' => 'Ir para o primeiro artigo',
		'focus_search' => 'Aceder à caixa de pesquisa',
		'global_view' => 'Mudar para a visualização global',
		'help' => 'Mostrar documentação',
		'javascript' => 'O JavaScript deve estar ativado para utilizar atalhos',
		'last_article' => 'Ir para o último artigo',
		'load_more' => 'Carregar mais artigos',
		'mark_favorite' => 'Marcar como favorito',
		'mark_read' => 'Marcar como lido',
		'navigation' => 'Navegação',
		'navigation_help' => 'Com o modificador <kbd>⇧ Shift</kbd>, os atalhos de navegação aplicam-se aos feeds.<br/>Com o modificador <kbd>Alt ⎇</kbd>, aplicam-se às categorias.',
		'navigation_no_mod_help' => 'Os seguintes atalhos de navegação não suportam modificadores.',
		'next_article' => 'Saltar para o próximo artigo',
		'next_unread_article' => 'Abrir o próximo artigo não lido',
		'non_standard' => 'Algumas teclas (<kbd>%s</kbd>) podem não funcionar como atalhos.',
		'normal_view' => 'Mudar para a visualização normal',
		'other_action' => 'Outras ações',
		'previous_article' => 'Saltar para o artigo anterior',
		'reading_view' => 'Mudar para o modo de leitura',
		'rss_view' => 'Abrir como feed RSS',
		'see_on_website' => 'Ver no site original',
		'shift_for_all_read' => '+ <kbd>Alt ⎇</kbd> para marcar artigos anteriores como lidos<br />+ <kbd>⇧ Shift</kbd> para marcar todos os artigos como lidos',
		'skip_next_article' => 'Focar o próximo sem o abrir',
		'skip_previous_article' => 'Focar o anterior sem o abrir',
		'title' => 'Atalhos',
		'toggle_aside' => 'Alternar barra lateral',
		'toggle_media' => 'Reproduzir/pausar multimédia',
		'user_filter' => 'Aceder aos filtros de utilizador',
		'user_filter_help' => 'Se houver apenas um filtro, este é utilizado. Caso contrário, os filtros serão acessíveis pelos seus números.',
		'views' => 'Visualizações',
	),
	'user' => array(
		'articles_and_size' => '%s artigos (%s)',
		'current' => 'Utilizador atual',
		'is_admin' => 'é administrador',
		'users' => 'Utilizadores',
	),
);
