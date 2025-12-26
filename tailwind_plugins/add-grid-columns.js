export function addGridColumns(plugin) {
  return plugin(
    function ({ matchComponents, addComponents, theme }) {
      const values = theme('addGridColumns');

      matchComponents(
        {
          'grid-auto-cols': (value) => ({
            gridTemplateColumns: `repeat(auto-fill, minmax(min(${value}, 100%), 1fr))`,
          }),
          'grid-auto-cols-fixed': (value) => ({
            gridTemplateColumns: `repeat(auto-fill, ${value})`,
          }),
          'grid-left-cols': (value) => ({
            gridTemplateColumns: `${value} 1fr`,
          }),
          'grid-right-cols': (value) => ({
            gridTemplateColumns: `1fr ${value}`,
          }),
        },
        { values }
      );

      addComponents({
        '.grid-auto-cols-none': {
          gridTemplateColumns: 'revert',
        },
        '.grid-left-cols-none': {
          gridTemplateColumns: 'revert',
        },
        '.grid-right-cols-none': {
          gridTemplateColumns: 'revert',
        },
      });
    },
    {
      theme: {
        addGridColumns: ({ theme }) => ({
          ...theme('spacing'),
        }),
      },
    }
  );
}