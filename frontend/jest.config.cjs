module.exports = {
  testEnvironment: 'jsdom',
  roots: ['<rootDir>/src'],
  transform: { '^.+\\.[jt]sx?$': 'babel-jest' },
  setupFilesAfterEnv: ['<rootDir>/src/tests/setupTests.js'],
  moduleNameMapper: { '\\.(css|scss)$': '<rootDir>/src/tests/styleMock.js' },
  collectCoverageFrom: ['src/components/**/*.{js,jsx}', 'src/utils/**/*.{js,jsx}'],
  coverageDirectory: '../evidencias/cobertura',
  coverageThreshold: { global: { lines: 70, functions: 70, statements: 70, branches: 60 } },
};
