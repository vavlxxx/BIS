wp.domReady(() => {
    wp.blocks.registerBlockVariation('core/cover', {
        name: 'bis-service-cover',
        title: 'Обложка БИС',
        description: 'Обложка с фирменным бирюзовым фоном.',
        attributes: {
            customOverlayColor: '#167b88',
            dimRatio: 100,
            isDark: true,
        },
        isDefault: true,
        scope: ['inserter'],
        isActive: attributes => attributes.customOverlayColor === '#167b88' && !attributes.url && !attributes.useFeaturedImage,
    });
});
